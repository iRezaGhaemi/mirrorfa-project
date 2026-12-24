/* MIRRORFA SMS plugin — admin interactions */

/* Test send */
document.addEventListener("click", function (e) {
  if (!e.target || e.target.id !== "mf-sms-test") return;
  var phoneInput = document.querySelector('input[name="mirrorfa_sms[admin_phone]"]');
  var phone = phoneInput ? phoneInput.value.trim() : "";
  if (!phone) { alert("ابتدا شماره موبایل مدیر را در بالای صفحه وارد و ذخیره کنید."); return; }
  var btn = e.target;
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

/* Prereg status change (table rows) */
document.addEventListener("change", function (e) {
  if (!e.target || !e.target.classList.contains("mf-prereg-status")) return;
  var row = e.target.closest("tr[data-id]");
  if (!row) return;
  fetch(MirrorfaSms.restUrl + "prereg/status", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-WP-Nonce": MirrorfaSms.nonce },
    body: JSON.stringify({ id: parseInt(row.dataset.id, 10), status: e.target.value })
  }).then(function (r) { return r.json(); }).then(function (j) {
    if (!j || !j.ok) alert("ذخیره وضعیت ناموفق بود؛ دوباره تلاش کنید.");
  }).catch(function () { alert("خطا در ارتباط با سرور سایت."); });
});
