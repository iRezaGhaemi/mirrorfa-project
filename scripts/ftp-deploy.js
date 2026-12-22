#!/usr/bin/env node
/**
 * FTP relay — runs during the Vercel build (buildCommand).
 *
 * MODE (env FTP_MODE):
 *   probe  — connect, detect web root, print root listing. NO writes.
 *   deploy — upload static site files + theme zip to the web root.
 *            Overwrites matching files; NEVER deletes anything.
 *
 * Credentials come from Vercel environment variables (FTP_HOST, FTP_USER,
 * FTP_PASSWORD, FTP_PORT) — never from this repository.
 */
"use strict";

const ftp = require("basic-ftp");
const fs = require("fs");
const path = require("path");

const MODE = (process.env.FTP_MODE || "probe").trim();
const HOST = process.env.FTP_HOST || "mirrorfa.com";
const PORT = parseInt(process.env.FTP_PORT || "21", 10);
const USER = process.env.FTP_USER;
const PASS = process.env.FTP_PASSWORD;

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
  return items;
}

async function connect() {
  if (!USER || !PASS) throw new Error("FTP_USER / FTP_PASSWORD env vars missing");
  const attempts = [
    { label: "plain ftp", secure: false, port: PORT },
    { label: "explicit ftps", secure: "explicit", port: PORT },
    { label: "implicit ftps", secure: "implicit", port: 990 },
  ];
  let lastErr = null;
  for (const a of attempts) {
    const client = new ftp.Client(30000);
    try {
      await client.access({ host: HOST, user: USER, password: PASS, port: a.port, secure: a.secure });
      log(`connected via ${a.label} -> ${HOST}:${a.port}`);
      client.ftp.verbose = false;
      return client;
    } catch (err) {
      lastErr = err;
      log(`attempt ${a.label} failed: ${err.message}`);
      try { client.close(); } catch (_) { /* ignore */ }
    }
  }
  throw lastErr || new Error("all connection modes failed");
}

async function detectRoot(client) {
  for (const cand of ROOT_CANDIDATES) {
    try {
      await client.send("CWD", "/" + cand);
      log(`web root detected: /${cand}`);
      return "/" + cand;
    } catch (_) { /* try next */ }
  }
  await client.send("CWD", "/");
  log("web root: / (no candidate dir found)");
  return "/";
}

async function listAndLog(client, label) {
  const list = await client.list();
  log(`--- listing ${label} (${list.length} entries) ---`);
  for (const e of list) {
    log(`  ${e.isDirectory() ? "d" : "-"} ${String(e.size).padStart(10)} ${e.name}`);
  }
  return list;
}

async function uploadAll(client, items) {
  log(`=== DEPLOY: ${items.length} files ===`);
  let ok = 0;
  for (const item of items) {
    const dir = path.posix.dirname(item.remote);
    await client.send("CWD", "/");
    if (dir && dir !== ".") await client.ensureDir(dir);
    const size = fs.statSync(item.local).size;
    await client.upload(item.local, path.posix.basename(item.remote));
    ok += 1;
    log(`  uploaded ${item.remote} (${size} bytes)`);
  }
  log(`=== DEPLOY DONE: ${ok}/${items.length} ===`);
}

async function main() {
  log(`MODE=${MODE} HOST=${HOST}:${PORT} USER=${USER}`);
  const client = await connect();
  try {
    const root = await detectRoot(client);
    const before = await listAndLog(client, `${root} (before)`);

    if (MODE === "probe") {
      const hasIndex = before.find((e) => e.name === "index.html");
      log(hasIndex ? `existing index.html: ${hasIndex.size} bytes` : "no index.html at root yet");
      log("PROBE OK — no files written.");
      return;
    }

    if (MODE !== "deploy") throw new Error(`unknown FTP_MODE: ${MODE}`);

    const items = collectFiles();
    await uploadAll(client, items);
    await listAndLog(client, `${root} (after deploy)`);
    log("DEPLOY OK");
  } finally {
    try { client.close(); } catch (_) { /* ignore */ }
  }
}

main().catch((err) => {
  console.error("[ftp-relay] FAILED:", err && err.stack ? err.stack : err);
  process.exit(1);
});
