#!/usr/bin/env node
/**
 * WordPress setup for the mirrorfa host — run only from the manually
 * dispatched "WP Setup" workflow (never on push).
 *
 * WP_MODE:
 *   core — upload WordPress core + the MIRRORFA theme. The static site keeps
 *          serving at "/": the root index.php (static shim) and .htaccess are
 *          left untouched. WordPress becomes reachable at /wp-admin/ for setup.
 *   full — everything in core PLUS the switch: WordPress's own root index.php
 *          overwrites the static shim and a standard WordPress .htaccess
 *          replaces the DirectoryIndex one, so "/" runs WordPress (it shows the
 *          setup screen until wp-admin setup is completed in the browser).
 *
 * If DB_NAME / DB_USER / DB_PASSWORD (+ optional DB_HOST) env vars are present,
 * a ready wp-config.php is uploaded too, shrinking the browser step to the
 * final install form.
 *
 * Never deletes remote files. Overwrites only WordPress-owned paths, and in
 * full mode exactly two switch files (root index.php, .htaccess).
 */
"use strict";

const { execSync } = require("child_process");
const crypto = require("crypto");
const ftp = require("basic-ftp");
const fs = require("fs");
const os = require("os");
const path = require("path");

const MODE = (process.env.WP_MODE || "core").trim();
const HOST = process.env.FTP_HOST || "mirrorfa.com";
const USER_LIST = (process.env.FTP_USER || "arenaai@mirrorfa.com")
  .split(",").map((s) => s.trim()).filter(Boolean);
const PASS = process.env.FTP_PASSWORD;
const PORT_LIST = (process.env.FTP_PORT || "21")
  .split(",").map((s) => parseInt(s.trim(), 10)).filter(Number.isFinite);

const ROOT_CANDIDATES = ["public_html", "httpdocs", "htdocs", "www", "web", "webroot"];
const THEME_SRC = "wordpress-theme/mirrorfa";
const THEME_REMOTE = "wp-content/themes/mirrorfa";
const WP_DL_DIR = "/tmp/mf-wp";
const WP_VERSION = process.env.WP_VERSION || "7.2";
let WP_ROOT = WP_DL_DIR + "/wordpress";

const WP_HTACCESS = `# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
`;

const log = (...a) => console.log("[wp-setup]", ...a);

// Stage markers are emitted as raw workflow commands so they show up as live
// annotations while the job is still running (the wrapper uses tee).
function stage(name) {
  log(`STAGE: ${name}`);
  console.log(`::notice title=wp-setup stage::${name}`);
}

// ---------------------------------------------------------------- connection
async function tryFtp(user, port) {
  for (const [label, secure] of [["plain", false], ["explicit-ftps", "explicit"]]) {
    const client = new ftp.Client(20000);
    try {
      await client.access({ host: HOST, user, password: PASS, port, secure });
      log(`CONNECTED via ${label} user=${user} port=${port}`);
      return client;
    } catch (err) {
      const msg = String(err && err.message);
      log(`attempt ${label} user=${user} port=${port} -> ${msg}`);
      try { client.close(); } catch (_) { /* ignore */ }
      if (/530|531|532|authentication|login|authorized/i.test(msg)) return null;
    }
  }
  return null;
}

async function connect() {
  if (!PASS) throw new Error("FTP_PASSWORD env missing");
  for (const user of USER_LIST) {
    for (const port of PORT_LIST) {
      const client = await tryFtp(user, port);
      if (client) return client;
    }
  }
  throw new Error("all connection attempts failed");
}

async function detectRoot(client) {
  for (const cand of ROOT_CANDIDATES) {
    try {
      await client.send(`CWD /${cand}`);
      log(`web root detected: /${cand}`);
      return "/" + cand;
    } catch (_) { /* try next */ }
  }
  await client.send("CWD /");
  log("web root: / (no candidate dir found)");
  return "/";
}

// ---------------------------------------------------------------- core download
function ensureWpCore() {
  fs.rmSync(WP_DL_DIR, { recursive: true, force: true });
  fs.mkdirSync(WP_DL_DIR, { recursive: true });
  log(`downloading WordPress ${WP_VERSION} from the official GitHub mirror ...`);
  stage("download-start");
  const zipUrl = `https://codeload.github.com/WordPress/WordPress/zip/refs/tags/${WP_VERSION}`;
  execSync(`curl -fsSL --max-time 240 -o ${WP_DL_DIR}/wp.zip "${zipUrl}"`, { stdio: "pipe", timeout: 250000 });
  stage("download-done");
  execSync(`unzip -q ${WP_DL_DIR}/wp.zip -d ${WP_DL_DIR}`, { stdio: "pipe", timeout: 120000 });
  stage("extract-done");
  const rootDir = [`${WP_DL_DIR}/WordPress-${WP_VERSION}`, `${WP_DL_DIR}/wordpress`]
    .find((p) => fs.existsSync(`${p}/wp-load.php`));
  if (!rootDir) throw new Error("extracted WordPress core not found");
  WP_ROOT = rootDir;
  if (!fs.existsSync(`${WP_ROOT}/wp-load.php`) || !fs.existsSync(`${WP_ROOT}/wp-admin`)) {
    throw new Error("downloaded WordPress core looks invalid");
  }
  const ver = fs.readFileSync(`${WP_ROOT}/wp-includes/version.php`, "utf8")
    .match(/\$wp_version\s*=\s*'([^']+)'/);
  log(`WordPress ${ver ? ver[1] : "?"} extracted`);
  return ver ? ver[1] : "unknown";
}

// ---------------------------------------------------------------- file sets
function walk(dir, base = dir) {
  const out = [];
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, e.name);
    if (e.isDirectory()) out.push(...walk(p, base));
    else out.push({ local: p, remote: path.relative(base, p).split(path.sep).join("/") });
  }
  return out;
}

function phpQuote(v) {
  return String(v).replace(/\\/g, "\\\\").replace(/'/g, "\\'");
}

function maybeWpConfig() {
  const need = ["DB_NAME", "DB_USER", "DB_PASSWORD"];
  if (!need.every((k) => process.env[k])) {
    log("no DB_* env vars — wp-config.php will be created by the browser setup wizard");
    return null;
  }
  const sample = fs.readFileSync(`${WP_ROOT}/wp-config-sample.php`, "utf8");
  const salt = () => crypto.randomBytes(48).toString("base64");
  let cfg = sample
    .replace("define( 'DB_NAME', 'database_name_here' );", `define( 'DB_NAME', '${phpQuote(process.env.DB_NAME)}' );`)
    .replace("define( 'DB_USER', 'username_here' );", `define( 'DB_USER', '${phpQuote(process.env.DB_USER)}' );`)
    .replace("define( 'DB_PASSWORD', 'password_here' );", `define( 'DB_PASSWORD', '${phpQuote(process.env.DB_PASSWORD)}' );`)
    .replace("define( 'DB_HOST', 'localhost' );", `define( 'DB_HOST', '${phpQuote(process.env.DB_HOST || "localhost")}' );`)
    .replace(/put your unique phrase here/g, () => salt());
  const f = path.join(os.tmpdir(), "mf-wp-config.php");
  fs.writeFileSync(f, cfg);
  log("wp-config.php prepared from DB_* env vars");
  return { local: f, remote: "wp-config.php" };
}

function collectSwitchItems() {
  // WordPress core is already on the host: the switch only writes the two
  // root files Apache serves before index.html (WP's index.php + WP .htaccess),
  // plus wp-config.php when DB_* env vars are available (otherwise the browser
  // setup wizard creates it). No core re-upload, no remote directory creation.
  const items = [];
  const idx = path.join(WP_ROOT, "index.php");
  if (!fs.existsSync(idx)) throw new Error("WP index.php missing from download");
  items.push({ local: idx, remote: "index.php" });
  const ht = path.join(os.tmpdir(), "mf-wp-htaccess");
  fs.writeFileSync(ht, WP_HTACCESS);
  items.push({ local: ht, remote: ".htaccess" });
  const cfg = maybeWpConfig();
  if (cfg) items.push(cfg);
  return items;
}

function collectItems() {
  let items = walk(WP_ROOT).filter((i) => !i.remote.startsWith("wp-content/"));
  if (MODE === "core") {
    // keep serving the static site at "/" — do not touch the switch files
    items = items.filter((i) => i.remote !== "index.php");
  }
  items.push(...walk(THEME_SRC).map((i) => ({
    local: i.local,
    remote: `${THEME_REMOTE}/${i.remote}`,
  })));
  if (MODE === "full") {
    const ht = path.join(os.tmpdir(), "mf-wp-htaccess");
    fs.writeFileSync(ht, WP_HTACCESS);
    items.push({ local: ht, remote: ".htaccess" });
  }
  const cfg = maybeWpConfig();
  if (cfg) items.push(cfg);
  return items;
}

// ---------------------------------------------------------------- upload
async function ensureDirs(client, items, root) {
  const dirs = new Set();
  for (const item of items) {
    const d = path.posix.dirname(item.remote);
    if (d && d !== ".") dirs.add(d);
  }
  const sorted = [...dirs].sort(); // parents before children
  for (const d of sorted) {
    await client.send(`CWD ${root}`);
    await client.ensureDir(d);
  }
  log(`prepared ${sorted.length} directories`);
}

async function uploadParallel(items, root, workers) {
  const n = Math.max(1, Math.min(workers, items.length));
  const buckets = Array.from({ length: n }, () => []);
  items.forEach((item, i) => buckets[i % n].push(item));
  log(`=== UPLOAD: ${items.length} files via ${n} parallel connections (mode=${MODE}, root=${root}) ===`);
  let done = 0;
  const counts = await Promise.all(
    buckets.map(async (bucket, idx) => {
      let client = await connect();
      let ok = 0;
      try {
        await client.send(`CWD ${root}`);
        for (const item of bucket) {
          let uploaded = false;
          for (let attempt = 1; attempt <= 3 && !uploaded; attempt++) {
            try {
              await client.upload(item.local, item.remote);
              uploaded = true;
            } catch (err) {
              log(`  worker ${idx + 1}: ${item.remote} failed (attempt ${attempt}/3): ${err.message}`);
              if (attempt === 3) throw err;
              try { client.close(); } catch (_) { /* ignore */ }
              await new Promise((r) => setTimeout(r, 2000));
              client = await connect();
              await client.send(`CWD ${root}`);
            }
          }
          ok += 1;
          done += 1;
          if (done % 300 === 0) log(`  progress ${done}/${items.length}`);
        }
        log(`  worker ${idx + 1}: ${ok}/${bucket.length}`);
        return ok;
      } finally {
        try { client.close(); } catch (_) { /* ignore */ }
      }
    })
  );
  const total = counts.reduce((a, b) => a + b, 0);
  log(`=== UPLOAD DONE: ${total}/${items.length} ===`);
}

async function main() {
  log(`WP_MODE=${MODE} HOST=${HOST}`);
  if (!["core", "full", "doctor", "activate", "theme", "plugins"].includes(MODE)) throw new Error(`unknown WP_MODE: ${MODE}`);
  if (MODE === "activate") {
    // One-time theme activation: upload a self-deleting mu-plugin that calls
    // switch_theme('mirrorfa') before the active theme's functions.php loads.
    // No core download needed for this mode.
    const client = await connect();
    stage("connected");
    const root = await detectRoot(client);
    const php = [
      "<?php",
      "// One-time MIRRORFA theme activation — generated by wp-setup mode=activate.",
      "// Runs before the active theme loads, switches to MIRRORFA, then removes itself.",
      "if ( get_option( 'stylesheet' ) !== 'mirrorfa' ) {",
      "    switch_theme( 'mirrorfa', 'mirrorfa' );",
      "}",
      "if ( get_option( 'stylesheet' ) === 'mirrorfa' ) {",
      "    @unlink( __FILE__ );",
      "}",
      "",
    ].join("\n");
    const f = path.join(os.tmpdir(), "mf-activate.php");
    fs.writeFileSync(f, php);
    await client.send(`CWD ${root}`);
    await client.ensureDir("wp-content/mu-plugins");
    await client.upload(f, "mirrorfa-activate.php");
    try { client.close(); } catch (_) { /* ignore */ }
    log("uploaded wp-content/mu-plugins/mirrorfa-activate.php — load any site page to activate");
    stage("activate-uploaded");
    log("ACTIVATE OK");
    return;
  }
  if (MODE === "theme") {
    // Re-upload only the theme directory — fast iteration on design/panel
    // files without touching WordPress core or the switch files.
    const client = await connect();
    stage("connected");
    const root = await detectRoot(client);
    const items = walk(THEME_SRC).map((i) => ({ local: i.local, remote: `${THEME_REMOTE}/${i.remote}` }));
    log(`uploading ${items.length} theme files to ${THEME_REMOTE}`);
    try {
      await ensureDirs(client, items, root);
    } finally {
      try { client.close(); } catch (_) { /* ignore */ }
    }
    stage(`collected-${items.length}-items`);
    stage("upload-start");
    await uploadParallel(items, root, 6);
    stage("upload-done");
    log(`THEME OK — ${items.length} files uploaded`);
    stage("theme-uploaded");

    // Ship the standalone SMS/prereg plugin too (lives in WP, not the theme).
    const PLUG_SRC = "wordpress-plugin/mirrorfa-sms";
    if (fs.existsSync(PLUG_SRC)) {
      const pClient = await connect();
      stage("plugin-connected");
      const pRoot = await detectRoot(pClient);
      const pItems = walk(PLUG_SRC).map((i) => ({ local: i.local, remote: `wp-content/plugins/mirrorfa-sms/${i.remote}` }));
      log(`uploading ${pItems.length} mirrorfa-sms plugin files`);
      try {
        await ensureDirs(pClient, pItems, pRoot);
      } finally {
        try { pClient.close(); } catch (_) { /* ignore */ }
      }
      stage(`plugin-collected-${pItems.length}-items`);
      await uploadParallel(pItems, pRoot, 6);
      stage("plugin-uploaded");
      // Self-deleting mu-plugin: activates mirrorfa-sms on the next request.
      const act = [
        "<?php",
        "// One-time activation for the mirrorfa-sms plugin (generated by wp-setup mode=theme).",
        "$a = get_option( 'active_plugins', array() );",
        "if ( ! in_array( 'mirrorfa-sms/mirrorfa-sms.php', $a, true ) ) {",
        "    $a[] = 'mirrorfa-sms/mirrorfa-sms.php';",
        "    sort( $a );",
        "    update_option( 'active_plugins', $a );",
        "}",
        "@unlink( __FILE__ );",
        "",
      ].join("\n");
      const af = path.join(os.tmpdir(), "mf-activate-sms.php");
      fs.writeFileSync(af, act);
      const aClient = await connect();
      try {
        await aClient.send(`CWD ${pRoot}`);
        await aClient.ensureDir("wp-content/mu-plugins");
        await aClient.upload(af, "mirrorfa-activate-sms.php");
      } finally {
        try { aClient.close(); } catch (_) { /* ignore */ }
      }
      stage("plugin-activated");
    }
    return;
  }
  if (MODE === "plugins") {
    // Download essential plugins from wordpress.org (runner egress OK),
    // upload missing ones, then activate via a self-deleting mu-plugin.
    const PLUGIN_SLUGS = ["updraftplus", "antispam-bee", "limit-login-attempts-reloaded"];
    const PLUGIN_MAIN = {
      updraftplus: "updraftplus/updraftplus.php",
      "antispam-bee": "antispam-bee/antispam-bee.php",
      "limit-login-attempts-reloaded": "limit-login-attempts-reloaded/limit-login-attempts-reloaded.php",
    };
    const dl = "/tmp/mf-plugins";
    fs.rmSync(dl, { recursive: true, force: true });
    fs.mkdirSync(dl, { recursive: true });
    for (const slug of PLUGIN_SLUGS) {
      stage(`dl-${slug}`);
      log(`downloading ${slug} ...`);
      execSync(`curl -fsSL --max-time 240 -o ${dl}/${slug}.zip https://downloads.wordpress.org/plugin/${slug}.latest-stable.zip`, { stdio: "pipe", timeout: 250000 });
      execSync(`unzip -q -o ${dl}/${slug}.zip -d ${dl}`, { stdio: "pipe", timeout: 120000 });
    }
    stage("plugins-downloaded");
    const client = await connect();
    stage("connected");
    const root = await detectRoot(client);
    let items = [];
    const missing = [];
    for (const slug of PLUGIN_SLUGS) {
      let present = false;
      try { await client.send(`SIZE wp-content/plugins/${PLUGIN_MAIN[slug]}`); present = true; } catch (_) { /* absent */ }
      if (present) { log(`${slug} already on host — skipping upload`); continue; }
      missing.push(slug);
      items = items.concat(walk(`${dl}/${slug}`).map((i) => ({ local: i.local, remote: `wp-content/plugins/${slug}/${i.remote}` })));
    }
    if (items.length) {
      log(`uploading ${items.length} plugin files (${missing.join(", ")})`);
      try { await ensureDirs(client, items, root); } finally { try { client.close(); } catch (_) { /* ignore */ } }
      stage(`collected-${items.length}-items`);
      stage("upload-start");
      await uploadParallel(items, root, 6);
      stage("upload-done");
    } else {
      try { client.close(); } catch (_) { /* ignore */ }
      log("all plugins already present — upload skipped");
    }
    // Activation mu-plugin: runs before plugins load on the next request,
    // enables pretty permalinks (for /wp-json/), then removes itself.
    const act = [
      "<?php",
      "// One-time plugin activation — generated by wp-setup mode=plugins.",
      "$mf_activate = array(",
      "    'updraftplus/updraftplus.php',",
      "    'antispam-bee/antispam-bee.php',",
      "    'limit-login-attempts-reloaded/limit-login-attempts-reloaded.php',",
      ");",
      "$mf_active = get_option( 'active_plugins', array() );",
      "$mf_changed = false;",
      "foreach ( $mf_activate as $mf_p ) {",
      "    if ( ! in_array( $mf_p, $mf_active, true ) && file_exists( WP_PLUGIN_DIR . '/' . $mf_p ) ) {",
      "        $mf_active[] = $mf_p;",
      "        $mf_changed = true;",
      "    }",
      "}",
      "if ( $mf_changed ) { sort( $mf_active ); update_option( 'active_plugins', $mf_active ); }",
      "if ( '' === get_option( 'permalink_structure' ) ) {",
      "    update_option( 'permalink_structure', '/%postname%/' );",
      "    flush_rewrite_rules();",
      "}",
      "@unlink( __FILE__ );",
      "",
    ].join("\n");
    const af = path.join(os.tmpdir(), "mf-activate-plugins.php");
    fs.writeFileSync(af, act);
    const client2 = await connect();
    try {
      await client2.send(`CWD ${root}`);
      await client2.ensureDir("wp-content/mu-plugins");
      await client2.upload(af, "mirrorfa-activate-plugins.php");
    } finally { try { client2.close(); } catch (_) { /* ignore */ } }
    log("PLUGINS OK — activation mu-plugin uploaded (self-deletes on next request)");
    stage("plugins-done");
    return;
  }
  const version = ensureWpCore();
  stage("core-ready");
  if (MODE === "doctor") {
    log(`DOCTOR OK — WordPress ${version} download + extract works`);
    stage("doctor-ok");
    return;
  }
  const client = await connect();
  stage("connected");
  let root;
  let items;
  try {
    root = await detectRoot(client);
    let corePresent = false;
    try { await client.send("SIZE wp-load.php"); corePresent = true; } catch (_) { /* not there yet */ }
    const switchOnly = MODE === "full" && corePresent;
    if (switchOnly) log("WordPress core already present — uploading switch files only");
    items = switchOnly ? collectSwitchItems() : collectItems();
    await ensureDirs(client, items, root);
    stage(`collected-${items.length}-items`);
  } finally {
    try { client.close(); } catch (_) { /* ignore */ }
  }
  const parallel = parseInt(process.env.WP_PARALLEL || "6", 10);
  stage("upload-start");
  await uploadParallel(items, root, Number.isFinite(parallel) ? parallel : 6);
  stage("upload-done");
  const verify = await connect();
  try {
    await verify.send(`CWD ${root}`);
    const after = await verify.list();
    log(`--- root after upload (${after.length} entries) ---`);
    for (const e of after) log(`  ${e.isDirectory ? "d" : "-"} ${String(e.size).padStart(10)} ${e.name}`);
    try {
      await verify.send(`CWD ${root}/${THEME_REMOTE}`);
      const theme = await verify.list();
      log(`--- ${THEME_REMOTE} (${theme.length} entries) ---`);
      for (const e of theme) log(`  ${e.isDirectory ? "d" : "-"} ${String(e.size).padStart(10)} ${e.name}`);
    } catch (err) {
      log(`theme dir listing failed: ${err.message}`);
    }
    log(`WP_SETUP OK (WordPress ${version}, mode=${MODE})`);
    stage("done");
    if (MODE === "core") {
      log("static site untouched at / — WordPress ready at /wp-admin/ (setup wizard)");
    } else {
      log("switch done — open https://mirrorfa.com/ to run the WordPress installer");
    }
  } finally {
    try { verify.close(); } catch (_) { /* ignore */ }
  }
}

main().catch((err) => {
  console.error("[wp-setup] FAILED:", err && err.stack ? err.stack : err);
  process.exit(1);
});
