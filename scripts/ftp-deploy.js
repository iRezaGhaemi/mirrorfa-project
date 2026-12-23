#!/usr/bin/env node
/**
 * FTP relay — runs during the Vercel build (buildCommand).
 *
 * MODE (env FTP_MODE):
 *   probe  — connect, detect web root, print root listing. NO writes.
 *   deploy — upload static site files + theme zip to the web root.
 *            Overwrites matching files; NEVER deletes anything.
 *
 * Credentials come from Vercel environment variables — never this repository.
 * Tries a small matrix of usernames/ports plus SFTP to find a working login.
 */
"use strict";

const ftp = require("basic-ftp");
const fs = require("fs");
const os = require("os");
const path = require("path");

const MODE = (process.env.FTP_MODE || "probe").trim();
const HOST = process.env.FTP_HOST || "mirrorfa.com";
const USER_LIST = (process.env.FTP_USER || "arenaai@mirrorfa.com").split(",").map((s) => s.trim()).filter(Boolean);
const PASS = process.env.FTP_PASSWORD;
const PORT_LIST = (process.env.FTP_PORT || "21").split(",").map((s) => parseInt(s.trim(), 10)).filter(Boolean);

const ROOT_CANDIDATES = ["public_html", "httpdocs", "htdocs", "www", "web", "webroot"];
const STATIC_FILES = ["index.html", "favicon.ico", "favicon-32.png", "apple-touch-icon.png"];
const STATIC_DIRS = ["assets", "fonts", "panel"];
const THEME_SRC = "wordpress-theme/MIRRORFA_WordPress_Theme.zip";
const THEME_DST = "MIRRORFA_WordPress_Theme.zip";

const log = (...args) => console.log("[ftp-relay]", ...args);

function collectFiles() {
  const items = [];
  for (const f of STATIC_FILES) {
    if (fs.existsSync(f)) items.push({ local: f, remote: f });
  }
  for (const d of STATIC_DIRS) {
    const walk = (dir) => {
      for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const p = path.join(dir, entry.name);
        if (entry.isDirectory()) walk(p);
        else if (entry.isFile()) items.push({ local: p, remote: p.split(path.sep).join("/") });
      }
    };
    if (fs.existsSync(d)) walk(d);
  }
  if (fs.existsSync(THEME_SRC)) items.push({ local: THEME_SRC, remote: THEME_DST });
  // Hosting default page is an index.php that beats index.html in DirectoryIndex.
  // Upload a .htaccess that prefers index.html, plus a tiny index.php shim that
  // serves index.html — so the site wins whether or not AllowOverride is enabled.
  const ht = path.join(os.tmpdir(), "mirrorfa-htaccess");
  fs.writeFileSync(ht, "DirectoryIndex index.html\n");
  items.push({ local: ht, remote: ".htaccess" });
  const shim = path.join(os.tmpdir(), "mirrorfa-index-shim.php");
  fs.writeFileSync(shim, "<?php readfile(__DIR__ . '/index.html');\n");
  items.push({ local: shim, remote: "index.php" });
  return items;
}

/** Try plain then explicit-FTPS for one (user, port). Returns connected client or null. */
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
      if (/530|532|authentication|login/i.test(msg)) return null; // same creds on TLS won't help
    }
  }
  return null;
}

/** SFTP fallback on port 22 using ssh2. Returns { conn, sftp } or null. */
async function trySftp(user) {
  let Client;
  try {
    ({ Client } = require("ssh2"));
  } catch (_) {
    log("ssh2 not installed, skipping SFTP");
    return null;
  }
  const conn = new Client();
  try {
    await new Promise((resolve, reject) => {
      conn.on("ready", resolve).on("error", reject).connect({
        host: HOST, port: 22, username: user, password: PASS,
        readyTimeout: 15000, attempts: 1,
      });
    });
    const sftp = await new Promise((resolve, reject) => conn.sftp((err, s) => (err ? reject(err) : resolve(s))));
    log(`CONNECTED via sftp user=${user} port=22`);
    return { conn, sftp };
  } catch (err) {
    log(`attempt sftp user=${user} -> ${err.message}`);
    try { conn.end(); } catch (_) { /* ignore */ }
    return null;
  }
}

async function detectRootFtp(client) {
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

async function listAndLogFtp(client, label) {
  const list = await client.list();
  log(`--- listing ${label} (${list.length} entries) ---`);
  for (const e of list) log(`  ${e.isDirectory ? "d" : "-"} ${String(e.size).padStart(10)} ${e.name}`);
  return list;
}

async function uploadAllFtp(client, items, root) {
  log(`=== DEPLOY: ${items.length} files (root=${root}) ===`);
  let ok = 0;
  for (const item of items) {
    const dir = path.posix.dirname(item.remote);
    await client.send(`CWD ${root}`);
    if (dir && dir !== ".") await client.ensureDir(dir);
    const size = fs.statSync(item.local).size;
    await client.upload(item.local, path.posix.basename(item.remote));
    ok += 1;
    log(`  uploaded ${item.remote} (${size} bytes)`);
  }
  log(`=== DEPLOY DONE: ${ok}/${items.length} ===`);
}

// ---------------- SFTP helpers ----------------
function sftpMkdirP(sftp, absPath) {
  return new Promise((resolve) => {
    const parts = absPath.split("/").filter(Boolean);
    let i = 0;
    const next = () => {
      if (i >= parts.length) return resolve();
      const cur = "/" + parts.slice(0, ++i).join("/");
      sftp.stat(cur, (err) => {
        if (err) sftp.mkdir(cur, () => next());
        else next();
      });
    };
    next();
  });
}

function sftpList(sftp, dir) {
  return new Promise((resolve, reject) => sftp.readdir(dir, (err, list) => (err ? reject(err) : resolve(list))));
}

async function main() {
  log(`MODE=${MODE} HOST=${HOST} users=[${USER_LIST.join(" | ")}] ports=[${PORT_LIST.join(",")}]`);
  if (!PASS) throw new Error("FTP_PASSWORD env missing");

  // ---- connect (FTP matrix first, then SFTP)
  let client = null;
  let sftpBundle = null;
  let loginUser = null;
  outer: for (const user of USER_LIST) {
    for (const port of PORT_LIST) {
      client = await tryFtp(user, port);
      if (client) { loginUser = user; break outer; }
    }
  }
  if (!client) {
    for (const user of USER_LIST) {
      sftpBundle = await trySftp(user);
      if (sftpBundle) { loginUser = user; break; }
    }
  }
  if (!client && !sftpBundle) throw new Error("all connection attempts failed (see log above)");

  try {
    if (client) {
      const root = await detectRootFtp(client);
      const before = await listAndLogFtp(client, `${root} (before)`);
      if (MODE === "probe") {
        const hasIndex = before.find((e) => e.name === "index.html");
        log(hasIndex ? `existing index.html: ${hasIndex.size} bytes` : "no index.html at root yet");
        log("PROBE OK — no files written.");
        return;
      }
      if (MODE !== "deploy") throw new Error(`unknown FTP_MODE: ${MODE}`);
      let items = collectFiles();
      let wpOwned = false;
      try { await client.send(`CWD ${root}`); await client.send("SIZE wp-load.php"); wpOwned = true; } catch (_) { /* static host */ }
      if (wpOwned) {
        // WordPress serves "/" now — never overwrite its index.php or .htaccess.
        items = items.filter((i) => i.remote !== ".htaccess" && i.remote !== "index.php");
        log("WordPress detected (wp-load.php) — skipping .htaccess and index.php switch files");
      }
      await uploadAllFtp(client, items, root);
      await client.send(`CWD ${root}`);
      await listAndLogFtp(client, `${root} (after deploy)`);
      log("DEPLOY OK");
      return;
    }

    // SFTP path
    const { sftp } = sftpBundle;
    let root = "/";
    for (const cand of ROOT_CANDIDATES) {
      try {
        await new Promise((res, rej) => sftp.stat("/" + cand, (e) => (e ? rej(e) : res())));
        root = "/" + cand;
        break;
      } catch (_) { /* next */ }
    }
    log(`web root: ${root}`);
    const entries = await sftpList(sftp, root);
    log(`--- listing ${root} (${entries.length} entries) ---`);
    for (const e of entries) log(`  ${e.attrs && (e.attrs.mode & 0o170000) === 0o040000 ? "d" : "-"} ${String(e.attrs.size).padStart(10)} ${e.filename}`);

    if (MODE === "probe") {
      log("PROBE OK — no files written.");
      return;
    }
    if (MODE !== "deploy") throw new Error(`unknown FTP_MODE: ${MODE}`);

    const items = collectFiles();
    log(`=== DEPLOY: ${items.length} files ===`);
    let ok = 0;
    for (const item of items) {
      const abs = root.replace(/\/$/, "") + "/" + item.remote;
      await sftpMkdirP(sftp, path.posix.dirname(abs));
      await new Promise((res, rej) => sftp.fastPut(item.local, abs, (e) => (e ? rej(e) : res())));
      ok += 1;
      log(`  uploaded ${item.remote} (${fs.statSync(item.local).size} bytes)`);
    }
    log(`=== DEPLOY DONE: ${ok}/${items.length} ===`);
    log("DEPLOY OK");
  } finally {
    try { if (client) client.close(); } catch (_) { /* ignore */ }
    try { if (sftpBundle) { sftpBundle.sftp.end(); sftpBundle.conn.end(); } } catch (_) { /* ignore */ }
  }
}

main().catch((err) => {
  console.error("[ftp-relay] FAILED:", err && err.stack ? err.stack : err);
  process.exit(1);
});
