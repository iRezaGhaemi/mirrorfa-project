/* MIRRORFA SMS plugin — admin interactions */

/* Test send (header ghost button + inbox gradient button share .mf-sms-test) */
document.addEventListener("click", function (e) {
  var btn = e.target && e.target.closest ? e.target.closest(".mf-sms-test") : null;
  if (!btn) return;
  var phoneInput = document.querySelector('input[name="mirrorfa_sms[admin_phone]"]');
  var phone = phoneInput ? phoneInput.value.trim() : "";
  if (!phone) { alert("ابتدا شماره موبایل مدیر را در بالای صفحه وارد و ذخیره کنید."); return; }
  btn.disabled = true;
  fetch(MirrorfaSms.restUrl + "sms/test", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-WP-Nonce": MirrorfaSms.nonce },
    body: JSON.stringify({ phone: phone, text: "تست پیامک MIRRORFA — اتصال وب‌سرویس پیامک سالم است." })
  }).then(function (r) { return r.json(); }).then(function (j) {
    btn.disabled = false;
    if (j && j.ok) alert("پیامک تست ارسال شد." + (j.cost ? "\nهزینه: " + j.cost : ""));
    else alert("ارسال نشد: " + (j && j.error ? j.error : "خطای ناشناخته"));
  }).catch(function () { btn.disabled = false; alert("خطا در ارتباط با سرور سایت."); });
});

/* Password fields: show / hide */
document.addEventListener("click", function (e) {
  var t = e.target && e.target.closest ? e.target.closest(".mf-pw-toggle") : null;
  if (!t) return;
  var wrap = t.closest(".mf-pw-wrap");
  var inp = wrap ? wrap.querySelector("input") : null;
  if (!inp) return;
  var show = inp.type === "password";
  inp.type = show ? "text" : "password";
  t.textContent = show ? "پنهان" : "نمایش";
});

/* Callback URL copy */
document.addEventListener("click", function (e) {
  var t = e.target && e.target.closest ? e.target.closest(".mf-copy-cb") : null;
  if (!t) return;
  var el = document.getElementById("mf-cb-url");
  if (!el) return;
  var txt = el.textContent;
  function done() {
    var old = t.textContent;
    t.textContent = "کپی شد";
    setTimeout(function () { t.textContent = old; }, 1500);
  }
  function fallback() {
    var ta = document.createElement("textarea");
    ta.value = txt;
    ta.style.position = "fixed";
    ta.style.opacity = "0";
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand("copy"); } catch (err) {}
    document.body.removeChild(ta);
    done();
  }
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(txt).then(done).catch(fallback);
  } else {
    fallback();
  }
});

/* Prereg status change (table rows) */
var MF_STATUS_LBL = { "new": "جدید", "contacted": "تماس گرفته", "done": "انجام شده", "rejected": "رد شده" };
document.addEventListener("change", function (e) {
  if (!e.target || !e.target.classList.contains("mf-prereg-status")) return;
  var row = e.target.closest("tr[data-id]");
  if (!row) return;
  fetch(MirrorfaSms.restUrl + "prereg/status", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-WP-Nonce": MirrorfaSms.nonce },
    body: JSON.stringify({ id: parseInt(row.dataset.id, 10), status: e.target.value })
  }).then(function (r) { return r.json(); }).then(function (j) {
    if (!j || !j.ok) { alert("ذخیره وضعیت ناموفق بود؛ دوباره تلاش کنید."); return; }
    var wrap = e.target.closest(".mf-status-wrap");
    var btn = wrap ? wrap.querySelector(".mf-status-btn") : null;
    if (btn) {
      btn.className = "mf-status-btn mf-status-" + e.target.value;
      var lbl = btn.querySelector(".mf-status-lbl");
      if (lbl) lbl.textContent = MF_STATUS_LBL[e.target.value] || e.target.value;
    }
  }).catch(function () { alert("خطا در ارتباط با سرور سایت."); });
});

/* ── Prereg page UI (approved mockup): Persian digits, Jalali dates,
      search, status filter, 9-row pagination, refresh ───────────── */

function mfFa(s) {
  return String(s).replace(/[0-9]/g, function (d) { return "\u06f0\u06f1\u06f2\u06f3\u06f4\u06f5\u06f6\u06f7\u06f8\u06f9"[+d]; });
}
function mfPad(n) { return n < 10 ? "0" + n : String(n); }

/* Jalali conversion — port of jalaali-js (MIT, Behrang Noruzi Niya). */
function mfDiv(a, b) { return ~~(a / b); }
function mfMod(a, b) { return a - ~~(a / b) * b; }
var MF_BREAKS = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
function mfLeapFromCycle(jump, n) {
  var a = n;
  if (jump - n < 6) { a = n - jump + mfDiv(jump + 4, 33) * 33; }
  var leap = mfMod(mfMod(a + 1, 33) - 1, 4);
  if (leap === -1) { leap = 4; }
  return leap;
}
function mfJalCalCore(jy) {
  var gy = jy + 621, leapJ = -14, jp = MF_BREAKS[0], jm = 0, jump = 0, i;
  for (i = 1; i < MF_BREAKS.length; i++) {
    jm = MF_BREAKS[i]; jump = jm - jp;
    if (jy < jm) break;
    leapJ = leapJ + mfDiv(jump, 33) * 8 + mfDiv(mfMod(jump, 33), 4);
    jp = jm;
  }
  var n = jy - jp;
  leapJ = leapJ + mfDiv(n, 33) * 8 + mfDiv(mfMod(n, 33) + 3, 4);
  if (mfMod(jump, 33) === 4 && jump - n === 4) { leapJ += 1; }
  var leapG = mfDiv(gy, 4) - mfDiv((mfDiv(gy, 100) + 1) * 3, 4) - 150;
  return { gy: gy, march: 20 + leapJ - leapG, jump: jump, n: n };
}
function mfG2d(gy, gm, gd) {
  var d = mfDiv((gy + mfDiv(gm - 8, 6) + 100100) * 1461, 4) + mfDiv(153 * mfMod(gm + 9, 12) + 2, 5) + gd - 34840408;
  d = d - mfDiv(mfDiv(gy + 100100 + mfDiv(gm - 8, 6), 100) * 3, 4) + 752;
  return d;
}
function mfD2g(jdn) {
  var j = 4 * jdn + 139361631;
  j = j + mfDiv(mfDiv(4 * jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
  var i = mfDiv(mfMod(j, 1461), 4) * 5 + 308;
  var gd = mfDiv(mfMod(i, 153), 5) + 1;
  var gm = mfMod(mfDiv(i, 153), 12) + 1;
  var gy = mfDiv(j, 1461) - 100100 + mfDiv(8 - gm, 6);
  return { gy: gy, gm: gm, gd: gd };
}
function mfToJalali(gy, gm, gd) {
  var jdn = mfG2d(gy, gm, gd);
  var g = mfD2g(jdn);
  var jy = Math.min(g.gy - 621, 3177);
  var r = mfJalCalCore(jy);
  var jdn1f = mfG2d(r.gy, 3, r.march);
  var k = jdn - jdn1f;
  if (k >= 0) {
    if (k <= 185) { return { jy: jy, jm: 1 + mfDiv(k, 31), jd: mfMod(k, 31) + 1 }; }
    k -= 186;
  } else {
    jy -= 1; k += 179;
    if (mfLeapFromCycle(r.jump, r.n) === 1) { k += 1; }
  }
  return { jy: jy, jm: 7 + mfDiv(k, 30), jd: mfMod(k, 30) + 1 };
}

var MF_PER_PAGE = 9;
var mfPage = 1;

function mfFillDates() {
  function conv(str) {
    if (!str || str.length < 10) return null;
    var y = parseInt(str.slice(0, 4), 10), m = parseInt(str.slice(5, 7), 10), d = parseInt(str.slice(8, 10), 10);
    if (!y || !m || !d) return null;
    try { return mfToJalali(y, m, d); } catch (err) { return null; }
  }
  function jstr(j) { return j.jy + "/" + mfPad(j.jm) + "/" + mfPad(j.jd); }
  var i, els, j, t;
  els = document.querySelectorAll(".mf-jdate");
  for (i = 0; i < els.length; i++) { j = conv(els[i].getAttribute("data-t")); if (j) els[i].textContent = mfFa(jstr(j)); }
  els = document.querySelectorAll(".mf-jtime");
  for (i = 0; i < els.length; i++) { t = (els[i].getAttribute("data-t") || "").slice(11, 16); if (t) els[i].textContent = mfFa(t); }
  var up = document.getElementById("mf-last-update");
  if (up) {
    var now = up.getAttribute("data-now") || "";
    var jn = conv(now);
    up.textContent = "آخرین بروزرسانی: " + (jn ? mfFa(jstr(jn)) : now) + " — " + mfFa(now.slice(11, 16));
  }
}

function mfBuildPager(el, pages, go) {
  el.innerHTML = "";
  function mk(label, page, disabled, active) {
    var b = document.createElement("button");
    b.type = "button";
    b.textContent = label;
    if (label === "\u203a" || label === "\u2039") {
      b.className = "w-8 h-8 rounded-lg border border-slate-200 bg-white text-[13px] hover:bg-slate-50 transition " + (disabled ? "text-slate-400" : "text-slate-600");
    } else if (active) {
      b.className = "w-8 h-8 rounded-lg bg-indigo-600 text-white text-[13px] font-bold shadow-sm";
    } else {
      b.className = "w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 text-[13px] hover:bg-slate-50 transition num";
    }
    if (disabled) { b.disabled = true; } else { b.addEventListener("click", function () { go(page); }); }
    return b;
  }
  el.appendChild(mk("\u203a", mfPage - 1, mfPage <= 1, false));
  var nums = [], p, last = 0;
  for (p = 1; p <= pages; p++) { if (p === 1 || p === pages || Math.abs(p - mfPage) <= 1) nums.push(p); }
  nums.forEach(function (n) {
    if (last && n - last > 1) {
      var s = document.createElement("span");
      s.className = "w-8 h-8 flex items-center justify-center text-slate-300 text-[13px]";
      s.textContent = "\u2026";
      el.appendChild(s);
    }
    el.appendChild(mk(mfFa(n), n, false, n === mfPage));
    last = n;
  });
  el.appendChild(mk("\u2039", mfPage + 1, mfPage >= pages, false));
}

function mfPreregInit() {
  var rangeEl = document.getElementById("mf-range");
  var pagerEl = document.getElementById("mf-pagination");
  if (!rangeEl || !pagerEl) return;
  mfFillDates();
  var rows = Array.prototype.slice.call(document.querySelectorAll("tr[data-id]"));
  var pillEl = document.getElementById("mf-count-pill");
  var searchEl = document.getElementById("mf-prereg-search");
  var filterEl = document.getElementById("mf-prereg-filter");
  var total = parseInt(rangeEl.getAttribute("data-total"), 10) || 0;

  function render() {
    var q = ((searchEl && searchEl.value) || "").trim().toLowerCase();
    var st = (filterEl && filterEl.value) || "";
    var vis = [];
    rows.forEach(function (r) {
      var sel = r.querySelector("select.mf-prereg-status");
      var okSt = !st || (sel && sel.value === st);
      var okQ = !q || r.textContent.toLowerCase().indexOf(q) !== -1;
      var ok = okSt && okQ;
      r.classList.toggle("mf-filtered", !ok);
      r.style.display = "";
      if (ok) vis.push(r);
    });
    var pages = Math.max(1, Math.ceil(vis.length / MF_PER_PAGE));
    if (mfPage > pages) mfPage = pages;
    if (mfPage < 1) mfPage = 1;
    vis.forEach(function (r, i) {
      r.style.display = i >= (mfPage - 1) * MF_PER_PAGE && i < mfPage * MF_PER_PAGE ? "" : "none";
    });
    var start = vis.length ? (mfPage - 1) * MF_PER_PAGE + 1 : 0;
    var end = Math.min(mfPage * MF_PER_PAGE, vis.length);
    var cnt = vis.length ? end - start + 1 : 0;
    if (pillEl) pillEl.textContent = "نمایش " + mfFa(cnt) + " از " + mfFa(total);
    rangeEl.textContent = vis.length
      ? "نمایش " + mfFa(start) + "–" + mfFa(end) + " از " + mfFa(total) + " ثبت‌نام · بروزرسانی خودکار"
      : "نمایش ۰ از " + mfFa(total) + " ثبت‌نام · بروزرسانی خودکار";
    mfBuildPager(pagerEl, pages, function (p) { mfPage = p; render(); });
  }
  if (searchEl) searchEl.addEventListener("input", function () { mfPage = 1; render(); });
  if (filterEl) filterEl.addEventListener("change", function () { mfPage = 1; render(); });
  render();
}

document.addEventListener("click", function (e) {
  var t = e.target;
  if (t && t.closest && t.closest("#mf-prereg-refresh")) location.reload();
});

function mfInitPage() {
  mfFillDates();   // Jalali dates on both plugin pages (no-op when absent)
  mfPreregInit();  // search/filter/pagination (no-op outside the prereg page)
}
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", mfInitPage);
} else {
  mfInitPage();
}
