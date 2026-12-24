/* MIRRORFA admin panel */
(function ($) {
	'use strict';

	function reindex($rep) {
		$rep.find('.mf-rows .mf-row').each(function (i) {
			var $row = $(this);
			$row.find('.mf-row-num').text('#' + (i + 1));
			$row.find('input[name], textarea[name], select[name]').each(function () {
				var $el = $(this);
				$el.attr('name', $el.attr('name').replace(/\[\d+\]/, '[' + i + ']'));
			});
			$row.find('.mf-media').each(function () {
				var $m = $(this);
				$m.attr('data-input', $m.attr('data-input').replace(/\[\d+\]/, '[' + i + ']'));
			});
		});
	}

	/* Repeater: add / delete / reorder */
	$(document).on('click', '.mf-btn-add', function () {
		var $rep = $(this).closest('.mf-repeater');
		var $tpl = $rep.find('script.mf-row-tpl');
		var idx = $rep.find('.mf-rows .mf-row').length;
		var html = $tpl.html().replace(/__i__/g, idx);
		$rep.find('.mf-rows').append(html);
		reindex($rep);
	});

	$(document).on('click', '.mf-row-del', function () {
		var $rep = $(this).closest('.mf-repeater');
		$(this).closest('.mf-row').remove();
		reindex($rep);
	});

	$(document).on('click', '.mf-row-up', function () {
		var $row = $(this).closest('.mf-row');
		var $prev = $row.prev('.mf-row');
		if ($prev.length) {
			$row.insertBefore($prev);
			reindex($row.closest('.mf-repeater'));
		}
	});

	$(document).on('click', '.mf-row-down', function () {
		var $row = $(this).closest('.mf-row');
		var $next = $row.next('.mf-row');
		if ($next.length) {
			$row.insertAfter($next);
			reindex($row.closest('.mf-repeater'));
		}
	});

	/* Media library picker */
	$(document).on('click', '.mf-media-pick', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.mf-media');
		var lib = $wrap.data('lib') || 'image';
		var frame = wp.media({
			title: $wrap.data('title') || (lib === 'video' ? 'انتخاب ویدئو' : 'انتخاب تصویر'),
			multiple: false,
			library: { type: lib }
		});
		frame.on('select', function () {
			var url = frame.state().get('selection').first().get('url');
			$wrap.find('input[type="hidden"]').val(url);
			var $img = $wrap.find('.mf-media-preview');
			$img.attr('src', url).show();
		});
		frame.open();
	});

	$(document).on('click', '.mf-media-clear', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.mf-media');
		$wrap.find('input[type="hidden"]').val('');
		$wrap.find('.mf-media-preview').attr('src', '').hide();
	});

	/* Section sub-tabs: switch field groups client-side (no reload, keeps save intact) */
	$(document).on('click', '.mf-subtab', function () {
		var $btn = $(this);
		var $scope = $btn.closest('.mf-panel, .mf-content');
		$scope.find('.mf-subtab').removeClass('is-active').attr('aria-selected', 'false');
		$btn.addClass('is-active').attr('aria-selected', 'true');
		var key = String($btn.data('sub'));
		$scope.find('.mf-subpanel').each(function () {
			$(this).toggle(String($(this).data('subpanel')) === key);
		});
	});

	/* Keep active tab in URL hash for refresh persistence (progressive) */
	$(function () {
		if (location.hash.indexOf('#mf-') === 0) {
			var key = location.hash.replace('#mf-', '');
			var $tab = $('.mf-tab[href*="tab=' + key + '"]');
			if ($tab.length) {
				// server already picked tab via ?tab=; hash kept for convenience
			}
		}
	});
})(jQuery);

/* SMS test send (panel → theme REST endpoint, admin-only) */
document.addEventListener("click", function (e) {
  if (!e.target || e.target.id !== "mf-sms-test") return;
  var phoneInput = document.querySelector('input[name="mirrorfa[sms][admin_phone]"]');
  var phone = phoneInput ? phoneInput.value.trim() : "";
  if (!phone) { alert("ابتدا شماره موبایل مدیر را در همین صفحه وارد و ذخیره کنید."); return; }
  var btn = e.target;
  btn.disabled = true;
  fetch(MirrorfaAdmin.restUrl + "sms/test", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-WP-Nonce": MirrorfaAdmin.nonce },
    body: JSON.stringify({ phone: phone, text: "تست پیامک MIRRORFA — اتصال وب‌سرویس پیامک سالم است." })
  }).then(function (r) { return r.json(); }).then(function (j) {
    btn.disabled = false;
    if (j && j.ok) alert("پیامک تست ارسال شد." + (j.cost ? "\nهزینه: " + j.cost : ""));
    else alert("ارسال نشد: " + (j && j.error ? j.error : "خطای ناشناخته"));
  }).catch(function () { btn.disabled = false; alert("خطا در ارتباط با سرور سایت."); });
});

/* Prereg list: change status (fire to theme REST endpoint) */
document.addEventListener("change", function (e) {
  if (!e.target || !e.target.classList.contains("mf-prereg-status")) return;
  var row = e.target.closest(".mf-prereg-item");
  if (!row) return;
  fetch(MirrorfaAdmin.restUrl + "prereg/status", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-WP-Nonce": MirrorfaAdmin.nonce },
    body: JSON.stringify({ id: parseInt(row.dataset.id, 10), status: e.target.value })
  }).then(function (r) { return r.json(); }).then(function (j) {
    if (!j || !j.ok) alert("ذخیره وضعیت ناموفق بود؛ دوباره تلاش کنید.");
  }).catch(function () { alert("خطا در ارتباط با سرور سایت."); });
});
