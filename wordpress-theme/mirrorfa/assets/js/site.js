/* Hero Interactive Multi-User Candlestick & Equity Terminal */
const HERO_TIMEFRAMES = {
  "1M": {
    mainPct: "+12.8%",
    dd: "DD -2.4%",
    wr: "71.4%",
    yLabels: ["0%", "5%", "10%", "15%"],
    candles: [
      [18,22,15,20], [20,27,18,25], [25,29,21,23], [23,31,22,29],
      [29,34,26,33], [33,36,27,30], [30,41,29,39], [39,46,37,44],
      [44,48,39,41], [41,52,40,50], [50,58,48,56], [56,64,53,61],
      [61,67,56,59], [59,72,58,70], [70,79,68,77], [77,84,74,82]
    ],
    users: [
      { id: "A1", name: "حساب نمونه A · ضریب ۱.۵x", pct: "+19.2%", bar: 86 },
      { id: "B4", name: "حساب نمونه B · ضریب ۱.۰x", pct: "+12.8%", bar: 62 },
      { id: "C7", name: "حساب نمونه C · ضریب ۰.۵x", pct: "+6.4%",  bar: 36 }
    ]
  },
  "3M": {
    mainPct: "+21.6%",
    dd: "DD -4.1%",
    wr: "69.0%",
    yLabels: ["0%", "8%", "16%", "24%"],
    candles: [
      [14,20,11,18], [18,25,16,22], [22,24,15,17], [17,29,16,27],
      [27,35,25,33], [33,38,29,31], [31,43,30,41], [41,47,36,39],
      [39,51,38,49], [49,56,46,53], [53,62,50,60], [60,64,52,55],
      [55,68,54,66], [66,76,63,73], [73,82,70,80], [80,88,77,85]
    ],
    users: [
      { id: "A1", name: "حساب نمونه A · ضریب ۱.۵x", pct: "+32.4%", bar: 90 },
      { id: "B4", name: "حساب نمونه B · ضریب ۱.۰x", pct: "+21.6%", bar: 66 },
      { id: "C7", name: "حساب نمونه C · ضریب ۰.۵x", pct: "+10.8%", bar: 38 }
    ]
  },
  "6M": {
    mainPct: "+28.9%",
    dd: "DD -5.3%",
    wr: "67.8%",
    yLabels: ["0%", "12%", "24%", "36%"],
    candles: [
      [12,18,9,16], [16,23,14,21], [21,26,18,19], [19,28,17,26],
      [26,34,24,31], [31,33,22,25], [25,39,24,37], [37,45,35,43],
      [43,49,38,41], [41,53,40,51], [51,61,49,58], [58,63,51,54],
      [54,70,52,68], [68,78,65,75], [75,85,72,82], [82,91,79,88]
    ],
    users: [
      { id: "A1", name: "حساب نمونه A · ضریب ۱.۵x", pct: "+43.3%", bar: 92 },
      { id: "B4", name: "حساب نمونه B · ضریب ۱.۰x", pct: "+28.9%", bar: 68 },
      { id: "C7", name: "حساب نمونه C · ضریب ۰.۵x", pct: "+14.4%", bar: 40 }
    ]
  },
  "1Y": {
    mainPct: "+36.4%",
    dd: "DD -5.8%",
    wr: "68.2%",
    yLabels: ["0%", "15%", "30%", "45%"],
    candles: [
      [10,17,7,15], [15,22,12,20], [20,24,14,16], [16,29,15,27],
      [27,36,24,34], [34,38,27,30], [30,44,29,42], [42,49,39,46],
      [46,51,37,40], [40,56,39,54], [54,64,51,62], [62,67,54,58],
      [58,74,56,71], [71,82,69,79], [79,88,75,84], [84,94,81,91]
    ],
    users: [
      { id: "A1", name: "حساب نمونه A · ضریب ۱.۵x", pct: "+54.6%", bar: 95 },
      { id: "B4", name: "حساب نمونه B · ضریب ۱.۰x", pct: "+36.4%", bar: 71 },
      { id: "C7", name: "حساب نمونه C · ضریب ۰.۵x", pct: "+18.2%", bar: 42 }
    ]
  }
};

let activeHeroTf = "1Y";
let liveCandles = [];
let liveBasePct = 36.4;
let liveTickCount = 0;

function parsePct(str) {
  const m = String(str || "").match(/([\d.]+)/);
  return m ? parseFloat(m[1]) : 24.0;
}

function drawHeroSvg(candles, d, isMorph) {
  const svg = document.getElementById("hero-chart-svg");
  if (!svg) return;
  const W = 420, H = 156, padR = 42, padL = 8, padT = 14, padB = 26;
  const chartW = W - padL - padR;
  const chartH = H - padT - padB;
  const mapY = (v) => padT + chartH - (Math.max(4, Math.min(96, v)) / 100) * chartH;

  let out = `
    <defs>
      <linearGradient id="eqGrad" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#1EC6F7" stop-opacity="0.30"/>
        <stop offset="100%" stop-color="#1EC6F7" stop-opacity="0.0"/>
      </linearGradient>
    </defs>
  `;

  [0, 33.3, 66.6, 100].forEach((val, idx) => {
    const y = mapY(val);
    out += `<line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="rgba(156,226,252,0.11)" stroke-dasharray="3 4"/>`;
    out += `<text x="${W - 4}" y="${y + 3}" text-anchor="end" font-family="JBMono, monospace" font-size="8.5" fill="#7D9BB8">${d.yLabels[idx]}</text>`;
  });

  const n = candles.length;
  const stepX = chartW / n;
  const cw = Math.max(7, stepX * 0.5);
  const pts = [];

  candles.forEach((c, i) => {
    const [o, h, l, cl] = c;
    const cx = padL + i * stepX + stepX / 2;
    const bull = cl >= o;
    const color = bull ? "#22C58B" : "#FF6B81";
    const volH = Math.max(5, Math.abs(h - l) * 1.45 + 4);
    out += `<rect x="${cx - cw/2}" y="${H - 6 - volH}" width="${cw}" height="${volH}" rx="1" fill="${color}" opacity="${i === n - 1 ? 0.34 : 0.18}"/>`;
    out += `<line x1="${cx}" y1="${mapY(h)}" x2="${cx}" y2="${mapY(l)}" stroke="${color}" stroke-width="${i === n - 1 ? 1.8 : 1.3}" opacity="${i === n - 1 ? 1 : 0.85}"/>`;
    const bodyTop = mapY(Math.max(o, cl));
    const bodyH = Math.max(3, Math.abs(mapY(o) - mapY(cl)));
    out += `<rect x="${cx - cw/2}" y="${bodyTop}" width="${cw}" height="${bodyH}" rx="1.4" fill="${color}" opacity="${i === n - 1 ? 1 : 0.88}"/>`;
    pts.push(`${cx.toFixed(1)},${mapY(cl).toFixed(1)}`);
  });

  const lastX = (padL + (n - 1) * stepX + stepX / 2).toFixed(1);
  const firstX = (padL + stepX / 2).toFixed(1);
  const lastY = mapY(candles[n - 1][3]).toFixed(1);
  const bottomY = mapY(0).toFixed(1);

  out += `<line x1="${padL}" y1="${lastY}" x2="${W - padR}" y2="${lastY}" stroke="#1EC6F7" stroke-width="0.9" stroke-dasharray="3 3" opacity="0.55"/>`;
  out += `<path d="M${firstX},${bottomY} L${pts.join(" L")} L${lastX},${bottomY} Z" fill="url(#eqGrad)"/>`;
  out += `<polyline class="${isMorph ? "eq-line" : ""}" points="${pts.join(" ")}" fill="none" stroke="#1EC6F7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>`;
  out += `<circle class="live-sonar" cx="${lastX}" cy="${lastY}" r="5" fill="#1EC6F7" opacity="0.45"/>`;
  out += `<circle cx="${lastX}" cy="${lastY}" r="4" fill="#76F0FF" stroke="#041222" stroke-width="1.3"/>`;

  svg.innerHTML = out;
  if (isMorph) {
    svg.classList.remove("morphing");
    void svg.getBoundingClientRect();
    svg.classList.add("morphing");
  }
}

function renderHeroTerminal(tf) {
  activeHeroTf = tf;
  const d = HERO_TIMEFRAMES[tf] || HERO_TIMEFRAMES["1Y"];
  liveCandles = d.candles.map((c) => c.slice());
  liveBasePct = parsePct(d.mainPct);
  liveTickCount = 0;

  document.getElementById("hero-main-pct").textContent = d.mainPct;
  document.getElementById("hero-main-dd").textContent = d.dd;
  const hw = document.getElementById("hero-wr"); if (hw) hw.textContent = d.wr;

  drawHeroSvg(liveCandles, d, true);
}

function tickHeroChart() {
  if (document.hidden || !liveCandles.length) return;
  const d = HERO_TIMEFRAMES[activeHeroTf] || HERO_TIMEFRAMES["1Y"];
  liveTickCount += 1;

  if (liveTickCount % 2 === 0) {
    // Shift window left and spawn a fresh candle following a gentle profitable wave
    const prev = liveCandles[liveCandles.length - 1][3];
    const drift = prev > 82 ? -4.5 : (prev < 54 ? 5.2 : (Math.random() > 0.36 ? 3.1 : -2.6));
    const close = Math.max(46, Math.min(90, prev + drift));
    const hi = Math.min(94, Math.max(prev, close) + 1.8 + Math.random() * 2.5);
    const lo = Math.max(38, Math.min(prev, close) - 1.6 - Math.random() * 2.3);
    liveCandles.shift();
    liveCandles.push([prev, hi, lo, close]);
  } else {
    // Live micro-tick on the rightmost active candle
    const last = liveCandles[liveCandles.length - 1];
    const delta = (Math.random() - 0.42) * 3.8;
    const newCl = Math.max(45, Math.min(91, last[3] + delta));
    last[3] = newCl;
    last[1] = Math.min(95, Math.max(last[1], newCl + 0.9));
    last[2] = Math.max(36, Math.min(last[2], newCl - 0.9));
  }

  const lastClose = liveCandles[liveCandles.length - 1][3];
  const baseLast = d.candles[d.candles.length - 1][3];
  const livePct = Math.max(1.2, liveBasePct + (lastClose - baseLast) * 0.16);
  const pctEl = document.getElementById("hero-main-pct");
  if (pctEl) {
    pctEl.textContent = `+${livePct.toFixed(1)}%`;
    pctEl.classList.add("flash");
    setTimeout(() => pctEl.classList.remove("flash"), 360);
  }

  drawHeroSvg(liveCandles, d, false);
}

document.querySelectorAll(".tf-btn").forEach((btn) => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".tf-btn").forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    renderHeroTerminal(btn.dataset.tf);
  });
});
renderHeroTerminal("1Y");

if (!window.matchMedia || !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
  setInterval(tickHeroChart, 1800);
}

/* iPhone-Style Notification Cycling Stream (Hero Demo) */
const notifStage = document.getElementById("ios-notif-stage");
let notifIdx = 0;

function buildNotifEl(item, roleClass, timeLabel) {
  const el = document.createElement("div");
  el.className = `ios-notif ${roleClass}`;
  el.innerHTML = `
    <div class="ios-av-wrap">
      <img class="ios-av" src="${item.avatar}" alt="${item.name}">
      <span class="ios-app-dot"><img src="${SITE_CONFIG.appIcon}" alt=""></span>
    </div>
    <div class="ios-body">
      <div class="ios-row-top">
        <span class="ios-name">${item.name}</span>
        <span class="ios-time">${timeLabel}</span>
      </div>
      <div class="ios-sub">${item.note}</div>
    </div>
    <div class="ios-profit">
      <b>${item.amount}</b>
      <span>${item.pct}</span>
    </div>
  `;
  return el;
}

function renderNotifStack(animate = true) {
  if (!notifStage) return;
  const curr = SITE_CONFIG.notifications[notifIdx % SITE_CONFIG.notifications.length];
  const prev = SITE_CONFIG.notifications[(notifIdx - 1 + SITE_CONFIG.notifications.length) % SITE_CONFIG.notifications.length];
  notifStage.innerHTML = "";
  notifStage.appendChild(buildNotifEl(prev, "back", "۱ دقیقه پیش"));
  notifStage.appendChild(buildNotifEl(curr, animate ? "front entering" : "front", curr.time));
}

renderNotifStack(false);
setInterval(() => {
  notifIdx = (notifIdx + 1) % SITE_CONFIG.notifications.length;
  renderNotifStack(true);
}, 3200);


/* Recent Live Trades Archive Renderer & Filter */
function renderLiveArchive(filter = "all") {
  const box = document.getElementById("archive-list");
  const rows = SITE_CONFIG.recentLiveTrades
    .map((item, idx) => ({ ...item, idx }))
    .filter((item) => filter === "all" || item.resultType === filter);

  if (!rows.length) {
    box.innerHTML = `<div style="text-align:center;color:#9BB6D0;padding:18px;font-size:0.88rem;">نشستی با این فیلتر ثبت نشده است.</div>`;
    return;
  }

  box.innerHTML = rows.map((r) => {
    const coverSrc = r.cover || SITE_CONFIG.liveCovers[r.idx % SITE_CONFIG.liveCovers.length];
    const parts = r.resultLabel.split("·");
    const rVal = (parts[0] || "").trim();
    const rTxt = (parts[1] || "").trim();
    return `
    <article class="lv-card" onclick="openLiveReplay(${r.idx})" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLiveReplay(${r.idx});}">
      <div class="lv-thumb">
        <img src="${coverSrc}" alt="${r.title}">
        <div class="lv-top-row">
          <span class="lv-date">${r.date}</span>
          <span class="ar-res ${r.resultType}" style="backdrop-filter:blur(6px);padding:3px 9px;font-size:0.71rem;">
            <span class="mono" style="direction:ltr;unicode-bidi:isolate;">${rVal}</span><span>·</span><span>${rTxt}</span>
          </span>
        </div>
        <div class="lv-play" aria-hidden="true">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" style="margin-right:-2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
        </div>
        <span class="lv-dur">${r.duration.replace(" دقیقه", "m")}</span>
      </div>
      <div class="lv-body">
        <h4>${r.title}</h4>
        <p>${r.summary}</p>
        <div class="lv-foot">
          <span class="ar-pair" style="font-size:0.72rem;padding:3px 8px;">${r.pair}</span>
          <span class="ar-play" style="padding:5px 11px;font-size:0.76rem;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
            <span>بازپخش</span>
          </span>
        </div>
      </div>
    </article>`;
  }).join("");

  if (filter === "all") {
    box.innerHTML += `
      <article class="lv-card upcoming" onclick="openRsvpModal()" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openRsvpModal();}">
        <div class="gold-pill" style="margin-bottom:2px;font-size:0.75rem;padding:4px 12px;"><span class="gold-dot"></span><span>فقط روی طلا · XAUUSD</span></div>
        <h4 style="font-size:0.89rem;font-weight:800;color:#FFFFFF;line-height:1.45;">نشست بعدی لایو ترید طلا (XAUUSD)</h4>
        <p style="font-size:0.82rem;color:#A8C6E2;line-height:1.7;max-width:260px;">چهارشنبه‌ها و شنبه‌ها · ساعت ۲۰:۰۰ (تهران)<br>حضور رایگان همراه با پرسش و پاسخ زنده</p>
        <span class="btn btn-primary btn-sm" style="margin-top:6px;">رزرو حضور رایگان</span>
      </article>`;
  }
}

function openLiveReplay(idx) {
  const r = SITE_CONFIG.recentLiveTrades[idx];
  if (!r) return;
  document.getElementById("vm-badge").textContent = `آرشیو لایو ترید · ${r.date} · ${r.duration}`;
  document.getElementById("vm-title").textContent = r.title;
  document.getElementById("vm-desc").textContent = r.summary;

  const list = document.getElementById("vm-list");
  list.innerHTML = `
    <li>جفت‌ارز / نماد: ${r.pair}</li>
    <li>نتیجه ثبت‌شده (نمونه): ${r.resultLabel}</li>
    <li>مدت نشست: ${r.duration}</li>
    <li>تاریخ برگزاری: ${r.date}</li>
  `;

  const player = document.getElementById("vm-player");
  player.innerHTML = "";
  if (r.videoUrl) {
    if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(r.videoUrl)) {
      const vid = document.createElement("video");
      vid.src = r.videoUrl; vid.controls = true; vid.autoplay = true;
      player.appendChild(vid);
    } else {
      const iframe = document.createElement("iframe");
      iframe.src = r.videoUrl; iframe.allowFullscreen = true;
      iframe.allow = "autoplay; fullscreen; picture-in-picture";
      player.appendChild(iframe);
    }
  } else {
    player.innerHTML = `
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(30,198,247,0.16);border:1px solid rgba(118,214,250,0.45);display:flex;align-items:center;justify-content:center;color:#76D6FA;">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" style="margin-right:-2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
      </div>
      <div style="font-weight:800;font-size:0.98rem;color:#FFFFFF;">بازپخش این نشست آماده اتصال است</div>
      <div style="font-size:0.81rem;color:#93B2CF;max-width:440px;line-height:1.7;">
        لینک ویدئوی ضبط‌شده را در <span class="mono" style="color:#76D6FA;">SITE_CONFIG.recentLiveTrades[${idx}].videoUrl</span> وارد کنید تا بازپخش همین‌جا نمایش داده شود.
      </div>
    `;
  }
  document.getElementById("video-modal").classList.add("open");
}

document.querySelectorAll(".af-btn").forEach((btn) => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".af-btn").forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    renderLiveArchive(btn.dataset.filter);
  });
});
renderLiveArchive("all");

/* Apply config text & safe links */
const mfSetTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
mfSetTxt("broker-name-el", SITE_CONFIG.brokerName);
mfSetTxt("broker-sub-el", SITE_CONFIG.brokerSubtitle);
mfSetTxt("broker-initial", SITE_CONFIG.brokerInitial);
mfSetTxt("live-schedule-text", SITE_CONFIG.liveScheduleText);

let toastTimer;
function showToast(msg) {
  const t = document.getElementById("toast");
  t.textContent = msg;
  t.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove("show"), 3200);
}

document.querySelectorAll("[data-cfg-link]").forEach((el) => {
  const key = el.getAttribute("data-cfg-link");
  const url = SITE_CONFIG[key];
  if (url && key !== "copyTradeUrl") {
    el.setAttribute("href", url);
    el.setAttribute("target", "_blank");
    el.setAttribute("rel", "noopener noreferrer");
  } else {
    el.addEventListener("click", (e) => {
      const labels = {
        copyTradeUrl: "لینک شروع کپی‌ترید هنوز در SITE_CONFIG ثبت نشده است — فعلاً بخش ثبت‌نام بروکر را ببینید.",
        brokerSignupUrl: "لینک ثبت‌نام بروکر همکار هنوز در SITE_CONFIG ثبت نشده است.",
        liveTradeUrl: "لینک اتاق لایو ترید هنوز در SITE_CONFIG قرار نگرفته است. از دکمه «شرکت در لایو ترید بعدی» رزرو کنید.",
        telegramUrl: "آدرس تلگرام رسمی پس از ثبت در SITE_CONFIG فعال می‌شود.",
        instagramUrl: "آدرس پیج اینستاگرام رسمی پس از ثبت در SITE_CONFIG فعال می‌شود."
      };
      if (key === "copyTradeUrl") {
        e.preventDefault();
        openCopyModal();
      } else {
        e.preventDefault();
        showToast(labels[key] || "این لینک پس از تنظیم در SITE_CONFIG فعال می‌شود.");
      }
    });
  }
});

document.querySelectorAll("[data-cfg-mailto]").forEach((el) => {
  el.setAttribute("href", `mailto:${SITE_CONFIG.email}`);
});

/* Navbar scroll & mobile drawer */
const navbar = document.getElementById("navbar");
const menuBtn = document.getElementById("menu-btn");
const mobileDrawer = document.getElementById("mobile-drawer");

window.addEventListener("scroll", () => {
  navbar.classList.toggle("scrolled", window.scrollY > 24);
}, { passive: true });

menuBtn.addEventListener("click", () => {
  const isOpen = mobileDrawer.classList.toggle("open");
  menuBtn.setAttribute("aria-expanded", String(isOpen));
});
mobileDrawer.querySelectorAll("a").forEach((a) => {
  a.addEventListener("click", () => {
    mobileDrawer.classList.remove("open");
    menuBtn.setAttribute("aria-expanded", "false");
  });
});

/* Scroll spy active nav link */
const sectionIds = ["broker", "tutorials", "control", "live", "contact", "faq"];
const navAnchors = Array.from(document.querySelectorAll(".nav-links a"));
const spyObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      navAnchors.forEach((a) => {
        a.classList.toggle("active", a.getAttribute("href") === `#${entry.target.id}`);
      });
    }
  });
}, { rootMargin: "-35% 0px -55% 0px" });
sectionIds.forEach((id) => {
  const s = document.getElementById(id);
  if (s) spyObserver.observe(s);
});

/* Reveal animation */
const revObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("in");
      revObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });
document.querySelectorAll(".reveal").forEach((el) => {
  if (!el.classList.contains("in")) revObserver.observe(el);
});

/* Interactive Pause/Resume Demo Control */
let simPaused = false;
const simBtn = document.getElementById("sim-toggle-btn");
const simDot = document.getElementById("sim-dot");
const simTitle = document.getElementById("sim-title");
const simDesc = document.getElementById("sim-desc");

simBtn.addEventListener("click", () => {
  simPaused = !simPaused;
  if (simPaused) {
    simDot.classList.add("paused");
    simBtn.classList.add("resume");
    simBtn.textContent = "فعال‌سازی مجدد";
    simTitle.textContent = "پیش‌نمایش کنترل اتصال: کپی‌ترید متوقف شد";
    simDesc.textContent = "دیگر معامله جدیدی بازتاب داده نمی‌شود؛ سرمایه و تصمیم معاملات باز کاملاً در دست شماست.";
  } else {
    simDot.classList.remove("paused");
    simBtn.classList.remove("resume");
    simBtn.textContent = "توقف نمایشی";
    simTitle.textContent = "پیش‌نمایش کنترل اتصال: کپی‌ترید فعال است";
    simDesc.textContent = "نمونه نمایشی — با یک کلیک می‌توانید بازتاب معاملات جدید را متوقف کنید.";
  }
});


/* FAQ Accordion */
document.querySelectorAll(".faq-item .faq-q").forEach((btn) => {
  btn.addEventListener("click", () => {
    const item = btn.closest(".faq-item");
    const willOpen = !item.classList.contains("open");
    document.querySelectorAll(".faq-item").forEach((other) => {
      other.classList.remove("open");
      other.querySelector(".faq-q").setAttribute("aria-expanded", "false");
    });
    if (willOpen) {
      item.classList.add("open");
      btn.setAttribute("aria-expanded", "true");
    }
  });
});

/* Video modal */
function openVideoModal(idx) {
  const v = SITE_CONFIG.videos[idx];
  if (!v) return;
  document.getElementById("vm-badge").textContent = `${v.badge} · ${v.duration}`;
  document.getElementById("vm-title").textContent = v.title;
  document.getElementById("vm-desc").textContent = v.desc;
  document.getElementById("vm-list-label").textContent = "نکات کلیدی این آموزش:";

  const list = document.getElementById("vm-list");
  list.innerHTML = "";
  v.points.forEach((pt) => {
    const li = document.createElement("li");
    li.textContent = `✓ ${pt}`;
    list.appendChild(li);
  });

  const player = document.getElementById("vm-player");
  player.innerHTML = "";
  if (v.videoUrl) {
    if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(v.videoUrl)) {
      const vid = document.createElement("video");
      vid.src = v.videoUrl;
      vid.controls = true;
      vid.autoplay = true;
      player.appendChild(vid);
    } else {
      const iframe = document.createElement("iframe");
      iframe.src = v.videoUrl;
      iframe.allowFullscreen = true;
      iframe.allow = "autoplay; fullscreen; picture-in-picture";
      player.appendChild(iframe);
    }
  } else {
    player.innerHTML = `
      <div style="width:68px;height:68px;border-radius:50%;background:rgba(30,198,247,0.16);border:1px solid rgba(118,214,250,0.45);display:flex;align-items:center;justify-content:center;color:#76D6FA;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" style="margin-right:-2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
      </div>
      <div style="font-weight:800;font-size:1rem;color:#FFFFFF;">جایگاه پخش ویدئو آماده بارگذاری است</div>
      <div style="font-size:0.82rem;color:#93B2CF;max-width:440px;line-height:1.7;">
        پس از آپلود فایل ویدئو در آپارات، یوتیوب یا سرور اختصاصی، کافی است لینک آن را در بخش <span class="mono" style="color:#76D6FA;">SITE_CONFIG.videos[${idx}].videoUrl</span> قرار دهید تا همین‌جا پخش شود.
      </div>
    `;
  }

  document.getElementById("video-modal").classList.add("open");
}

/* Customer satisfaction (testimonial reel) modal */
function openTstmModal(idx) {
  const t = (SITE_CONFIG.testimonials || [])[idx];
  if (!t) return;
  document.getElementById("vm-badge").textContent = `رضایت مشتری · ${t.duration}`;
  document.getElementById("vm-title").textContent = t.name;
  document.getElementById("vm-desc").textContent = `${t.role} · همکاری: ${t.cooperation} · سود گزارش‌شده: ${t.amount} (${t.pct})`;
  document.getElementById("vm-list-label").textContent = "تجربه این کاربر:";

  const list = document.getElementById("vm-list");
  list.innerHTML = "";
  [`«${t.quote}»`, `میزان سود گزارش‌شده: ${t.amount} (${t.pct})`].forEach((pt) => {
    const li = document.createElement("li");
    li.textContent = `✓ ${pt}`;
    list.appendChild(li);
  });

  const player = document.getElementById("vm-player");
  player.innerHTML = "";
  if (t.videoUrl) {
    if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(t.videoUrl)) {
      const vid = document.createElement("video");
      vid.src = t.videoUrl;
      vid.controls = true;
      vid.autoplay = true;
      player.appendChild(vid);
    } else {
      const iframe = document.createElement("iframe");
      iframe.src = t.videoUrl;
      iframe.allowFullscreen = true;
      iframe.allow = "autoplay; fullscreen; picture-in-picture";
      player.appendChild(iframe);
    }
  } else {
    player.innerHTML = `
      <div style="width:68px;height:68px;border-radius:50%;background:rgba(30,198,247,0.16);border:1px solid rgba(118,214,250,0.45);display:flex;align-items:center;justify-content:center;color:#76D6FA;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" style="margin-right:-2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
      </div>
      <div style="font-weight:800;font-size:1rem;color:#FFFFFF;">جایگاه پخش ویدئوی رضایت آماده بارگذاری است</div>
      <div style="font-size:0.82rem;color:#93B2CF;max-width:440px;line-height:1.7;">
        پس از بارگذاری ویدئوی رضایت (فرمت ریل ۹:۱۶) در آپارات، یوتیوب یا سرور اختصاصی، لینک آن را در <span class="mono" style="color:#76D6FA;">SITE_CONFIG.testimonials[${idx}].videoUrl</span> قرار دهید تا همین‌جا پخش شود.
      </div>
    `;
  }

  document.getElementById("video-modal").classList.add("open");
}

function openRsvpModal() {
  document.getElementById("rsvp-msg").className = "form-msg";
  document.getElementById("rsvp-msg").textContent = "";
  document.getElementById("rsvp-modal").classList.add("open");
}

function openModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.add("open");
  document.body.style.overflow = "hidden";
}
function closeModal(id) {
  const m = document.getElementById(id);
  m.classList.remove("open");
  if (id === "video-modal") {
    document.getElementById("vm-player").innerHTML = "";
  }
}

document.querySelectorAll(".modal-backdrop").forEach((bd) => {
  bd.addEventListener("click", (e) => {
    if (e.target === bd) closeModal(bd.id);
  });
});
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    closeModal("video-modal");
    closeModal("rsvp-modal");
    closeModal("copy-modal");
    closeModal("prereg-modal");
  }
});

/* Countdown to next Wednesday or Saturday 20:00 Asia/Tehran (+03:30) */
function getNextLiveTarget() {
  const now = new Date();
  const tehranOffsetMs = 3.5 * 60 * 60 * 1000;
  const nowTehran = new Date(now.getTime() + tehranOffsetMs);
  const targetDays = [3, 6]; // Wed=3, Sat=6
  let best = null;
  for (let add = 0; add <= 7; add++) {
    const d = new Date(nowTehran);
    d.setUTCDate(nowTehran.getUTCDate() + add);
    if (targetDays.includes(d.getUTCDay())) {
      d.setUTCHours(20, 0, 0, 0);
      const utcTime = d.getTime() - tehranOffsetMs;
      if (utcTime > now.getTime()) {
        best = utcTime;
        break;
      }
    }
  }
  return best || (now.getTime() + 3 * 24 * 60 * 60 * 1000);
}

const liveTarget = getNextLiveTarget();
function updateCountdown() {
  const diff = Math.max(0, liveTarget - Date.now());
  const days = Math.floor(diff / 86400000);
  const hours = Math.floor((diff % 86400000) / 3600000);
  const mins = Math.floor((diff % 3600000) / 60000);
  const secs = Math.floor((diff % 60000) / 1000);
  const pad = (n) => String(n).padStart(2, "0");
  document.getElementById("cd-days").textContent = pad(days);
  document.getElementById("cd-hours").textContent = pad(hours);
  document.getElementById("cd-mins").textContent = pad(mins);
  document.getElementById("cd-secs").textContent = pad(secs);
}
updateCountdown();
setInterval(updateCountdown, 1000);

/* RSVP form validation & demo submit */
document.getElementById("rsvp-form").addEventListener("submit", (e) => {
  e.preventDefault();
  const name = document.getElementById("rv-name").value.trim();
  const contact = document.getElementById("rv-contact").value.trim();
  const msgEl = document.getElementById("rsvp-msg");
  if (name.length < 2 || contact.length < 3) {
    msgEl.className = "form-msg err";
    msgEl.textContent = "لطفاً نام و آیدی تلگرام یا ایمیل معتبر وارد کنید.";
    return;
  }
  msgEl.className = "form-msg ok";
  msgEl.textContent = `سپاس ${name}! رزرو نمایشی شما ثبت شد. پس از اتصال فرم به سرور/بات تلگرام، لینک اتاق لایو به «${contact}» ارسال خواهد شد.`;
  e.target.reset();
});

/* Contact form validation & demo submit */
document.getElementById("contact-form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const name = document.getElementById("cf-name").value.trim();
  const contact = document.getElementById("cf-contact").value.trim();
  const topic = document.getElementById("cf-topic").value;
  const message = document.getElementById("cf-message").value.trim();
  const msgEl = document.getElementById("contact-msg");

  if (name.length < 2 || contact.length < 3 || message.length < 6) {
    msgEl.className = "form-msg err";
    msgEl.textContent = "لطفاً نام، راه ارتباطی و حداقل یک جمله در بخش پیام وارد کنید.";
    return;
  }

  const phone = (document.getElementById("cf-phone")?.value || "").trim();
  const topicSel = document.getElementById("cf-topic");
  const topicText = topicSel.options[topicSel.selectedIndex].text;

  // Theme SMS endpoint — the server decides per panel auto-settings (best effort).
  let smsSent = false;
  try {
    const smsRes = await fetch("/?rest_route=/mirrorfa/v1/sms/contact", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ name, contact, phone, topic: topicText, message })
    });
    const smsJson = await smsRes.json();
    smsSent = !!(smsRes.ok && smsJson && smsJson.ok && !smsJson.skipped && smsJson.sent > 0);
  } catch (_) {}

  if (SITE_CONFIG.formEndpoint) {
    try {
      const res = await fetch(SITE_CONFIG.formEndpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name, contact, topic, message })
      });
      if (!res.ok) throw new Error("HTTP " + res.status);
      msgEl.className = "form-msg ok";
      msgEl.textContent = `ممنون ${name}! پیام شما با موفقیت ثبت شد.`;
      e.target.reset();
      return;
    } catch {
      msgEl.className = "form-msg err";
      msgEl.textContent = "ارسال به سرور انجام نشد. لطفاً مستقیماً از تلگرام یا ایمیل رسمی پیام دهید.";
      return;
    }
  }

  if (smsSent) {
    msgEl.className = "form-msg ok";
    msgEl.textContent = `سپاس ${name}! پیام شما ثبت شد و پیامک اعلان آن برای تیم پشتیبانی ارسال شد.`;
    e.target.reset();
    return;
  }

  msgEl.className = "form-msg ok";
  msgEl.textContent = `سپاس ${name}! فرم در نسخه پیش‌نمایش تأیید شد. برای ارسال واقعی، کافی است آدرس API یا فرم را در SITE_CONFIG.formEndpoint قرار دهید.`;
  e.target.reset();
});

/* Copy-Trade Rules & Consent Modal */
function openCopyModal() {
  const u = document.getElementById("cm-user-pct");
  const f = document.getElementById("cm-fee-pct");
  const r = document.getElementById("cm-risk-trade");
  const dd = document.getElementById("cm-max-dd");
  if (u && SITE_CONFIG.copyProfitUserPct) u.textContent = SITE_CONFIG.copyProfitUserPct;
  if (f && SITE_CONFIG.copyProfitFeePct) f.textContent = SITE_CONFIG.copyProfitFeePct;
  if (r && SITE_CONFIG.copyRiskPerTrade) r.textContent = SITE_CONFIG.copyRiskPerTrade;
  if (dd && SITE_CONFIG.copyMaxDrawdown) dd.textContent = SITE_CONFIG.copyMaxDrawdown;

  const chk = document.getElementById("copy-agree");
  const lbl = document.getElementById("consent-label");
  const btn = document.getElementById("copy-confirm-btn");
  if (chk) chk.checked = false;
  if (lbl) lbl.classList.remove("checked");
  if (btn) btn.disabled = true;

  // Close mobile drawer if open
  const drawer = document.getElementById("mobile-drawer");
  if (drawer) drawer.classList.remove("open");
  const mb = document.getElementById("menu-btn");
  if (mb) mb.setAttribute("aria-expanded", "false");

  openModal("copy-modal");
}

const copyAgreeEl = document.getElementById("copy-agree");
const copyConfirmBtn = document.getElementById("copy-confirm-btn");
const consentLabel = document.getElementById("consent-label");
if (copyAgreeEl && copyConfirmBtn) {
  copyAgreeEl.addEventListener("change", () => {
    copyConfirmBtn.disabled = !copyAgreeEl.checked;
    if (consentLabel) consentLabel.classList.toggle("checked", copyAgreeEl.checked);
  });
  copyConfirmBtn.addEventListener("click", () => {
    if (!copyAgreeEl.checked) return;
    const url = (SITE_CONFIG.copyTradeUrl || "").trim();
    closeModal("copy-modal");
    if (url) {
      window.open(url, "_blank", "noopener,noreferrer");
      showToast("تأیید شما ثبت شد — صفحه رسمی بروکر همکار در تب جدید باز شد.");
    } else {
      showToast("لینک شروع کپی‌ترید هنوز در SITE_CONFIG ثبت نشده است.");
    }
  });
}

// Intercept EVERY "شروع کپی‌ترید" link (even when copyTradeUrl is filled)
document.querySelectorAll('[data-cfg-link="copyTradeUrl"]').forEach((el) => {
  el.addEventListener("click", (e) => {
    e.preventDefault();
    e.stopImmediatePropagation();
    openCopyModal();
  }, true);
});


/* Pre-Registration Modal */
function openPreRegModal() {
  const fw = document.getElementById("pr-form-wrap");
  const sw = document.getElementById("pr-success");
  const er = document.getElementById("pr-err");
  if (fw) fw.style.display = "block";
  if (sw) sw.classList.remove("show");
  if (er) { er.classList.remove("show"); er.textContent = ""; }

  const drawer = document.getElementById("mobile-drawer");
  if (drawer) drawer.classList.remove("open");
  const mb = document.getElementById("menu-btn");
  if (mb) mb.setAttribute("aria-expanded", "false");

  openModal("prereg-modal");
}

document.querySelectorAll("[data-open-prereg]").forEach((el) => {
  el.addEventListener("click", (e) => {
    e.preventDefault();
    openPreRegModal();
  });
});

const prForm = document.getElementById("prereg-form");
if (prForm) {
  prForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fname = document.getElementById("pr-fname").value.trim();
    const lname = document.getElementById("pr-lname").value.trim();
    const phone = document.getElementById("pr-phone").value.trim();
    const handle = document.getElementById("pr-handle").value.trim();
    const budget = document.getElementById("pr-budget").value;
    const exp = document.getElementById("pr-exp").value;
    const note = document.getElementById("pr-note").value.trim();
    const er = document.getElementById("pr-err");

    const showErr = (msg) => {
      er.textContent = msg;
      er.classList.add("show");
    };

    if (!fname || !lname) {
      return showErr("لطفاً نام و نام خانوادگی خود را کامل وارد کنید.");
    }
    const digits = phone.replace(/\D/g, "");
    if (digits.length < 8) {
      return showErr("لطفاً یک شماره تماس معتبر (حداقل ۸ رقم) وارد کنید.");
    }

    er.classList.remove("show");
    const refCode = "MF-" + String(Math.floor(1000 + Math.random() * 9000));
    const payload = {
      refCode,
      firstName: fname,
      lastName: lname,
      phone,
      contact: handle,
      budget,
      experience: exp,
      note,
      symbol: "XAUUSD",
      submittedAt: new Date().toISOString()
    };

    try {
      const list = JSON.parse(localStorage.getItem("mirrorfa_prereg") || "[]");
      list.push(payload);
      localStorage.setItem("mirrorfa_prereg", JSON.stringify(list));
    } catch (_) {}

    // Theme SMS auto-welcome (panel-controlled) — fire and forget.
    fetch("/?rest_route=/mirrorfa/v1/sms/prereg", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        name: fname + " " + lname,
        phone,
        ref: refCode,
        handle: (document.getElementById("pr-handle")?.value || "").trim(),
        budget: (document.getElementById("pr-budget")?.value || "").trim(),
        exp: (document.getElementById("pr-exp")?.value || "").trim(),
        note: (document.getElementById("pr-note")?.value || "").trim()
      })
    }).catch(() => {});

    const btn = document.getElementById("pr-submit-btn");
    const origText = btn.textContent;
    btn.disabled = true;
    btn.textContent = "در حال ثبت...";

    const ep = (SITE_CONFIG.preRegEndpoint || "").trim();
    let liveSent = false;
    if (ep) {
      try {
        const res = await fetch(ep, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload)
        });
        liveSent = res.ok;
      } catch (_) {}
    }

    btn.disabled = false;
    btn.textContent = origText;

    document.getElementById("pr-form-wrap").style.display = "none";
    document.getElementById("pr-success-msg").innerHTML =
      `سپاس <strong>${fname} ${lname}</strong> گرامی؛ درخواست پیش‌ثبت‌نام شما با شماره <span class="mono" dir="ltr">${phone}</span> در لیست اولویت قرار گرفت.`;
    document.getElementById("pr-ref-code").textContent = refCode;
    if (liveSent) {
      document.getElementById("pr-demo-note").textContent = "اطلاعات شما با موفقیت ارسال شد و پشتیبانی در اولین فرصت با شما تماس می‌گیرد.";
    }
    document.getElementById("pr-success").classList.add("show");
    prForm.reset();
    showToast("پیش‌ثبت‌نام شما ثبت شد · کد پیگیری: " + refCode);
  });
}

/* ---------- Horizontal drag-scroll for video strips ---------- */
document.querySelectorAll(".videos-grid, .tstm-strip").forEach((grid) => {
  const rtl = getComputedStyle(grid).direction === "rtl";
  let dragging = false;
  let moved = false;
  let startX = 0;
  let startLeft = 0;

  grid.addEventListener("dragstart", (e) => e.preventDefault());

  grid.addEventListener("pointerdown", (e) => {
    if (e.pointerType === "touch" || e.button !== 0) return;
    dragging = true;
    moved = false;
    startX = e.clientX;
    startLeft = grid.scrollLeft;
  });

  window.addEventListener("pointermove", (e) => {
    if (!dragging) return;
    const dx = e.clientX - startX;
    if (!moved && Math.abs(dx) < 6) return;
    moved = true;
    grid.scrollLeft = startLeft + (rtl ? dx : -dx);
  });

  window.addEventListener("pointerup", () => {
    dragging = false;
  });
  window.addEventListener("pointercancel", () => {
    dragging = false;
  });

  /* suppress the click that follows a drag so cards don't open the modal */
  grid.addEventListener(
    "click",
    (e) => {
      if (moved) {
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }
    },
    true
  );
});
