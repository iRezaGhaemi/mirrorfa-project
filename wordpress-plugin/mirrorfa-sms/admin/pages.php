<?php
/**
 * Plugin admin pages: «تنظیمات پیامک» + «پیش‌ثبت‌نام‌ها» (wp-admin menu).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'mf_sms_admin_menu' );
function mf_sms_admin_menu() {
	// Two fully separate top-level menus: SMS settings and the prereg list.
	add_menu_page(
		'پیامک MIRRORFA',
		'پیامک MIRRORFA',
		'manage_options',
		'mirrorfa-sms',
		'mf_sms_settings_page',
		'dashicons-email-alt',
		61
	);
	add_menu_page(
		'پیش‌ثبت‌نام‌ها',
		'پیش‌ثبت‌نام‌ها',
		'manage_options',
		'mirrorfa-prereg',
		'mf_sms_prereg_page',
		'dashicons-admin-users',
		62
	);
}

add_action( 'admin_enqueue_scripts', 'mf_sms_admin_assets' );
function mf_sms_admin_assets( $hook ) {
	$is_sms    = ( false !== strpos( $hook, 'mirrorfa-sms' ) );
	$is_prereg = ( false !== strpos( $hook, 'mirrorfa-prereg' ) );
	if ( ! $is_sms && ! $is_prereg ) {
		return;
	}
	if ( $is_prereg ) {
		// Compiled Tailwind (local file, no CDN) — powers the prereg page design.
		wp_enqueue_style( 'mirrorfa-sms-tailwind', MF_SMS_URL . 'admin/tailwind.css', array(), MF_SMS_VER );
		// Vazirmatn — the mockup's typeface (approved design spec).
		wp_enqueue_style(
			'mirrorfa-vazirmatn',
			'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap',
			array(),
			null
		);
	}
	wp_enqueue_style( 'mirrorfa-sms-admin', MF_SMS_URL . 'admin/admin.css', array(), MF_SMS_VER );
	wp_enqueue_script( 'mirrorfa-sms-admin', MF_SMS_URL . 'admin/admin.js', array(), MF_SMS_VER, true );
	wp_localize_script(
		'mirrorfa-sms-admin',
		'MirrorfaSms',
		array(
			'restUrl' => esc_url_raw( rest_url( 'mirrorfa/v1/' ) ),
			'nonce'   => wp_create_nonce( 'wp_rest' ),
		)
	);
}

/** Settings save (admin-post). */
add_action( 'admin_post_mirrorfa_sms_save', 'mf_sms_admin_save' );
function mf_sms_admin_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی غیرمجاز.' );
	}
	check_admin_referer( 'mirrorfa_sms_save' );
	$in = isset( $_POST['mirrorfa_sms'] ) && is_array( $_POST['mirrorfa_sms'] ) ? wp_unslash( $_POST['mirrorfa_sms'] ) : array();
	mf_sms_save( $in );
	wp_safe_redirect( add_query_arg( array( 'page' => 'mirrorfa-sms', 'saved' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}

function mf_sms_field_row( $label, $html, $desc = '' ) {
	echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped fragments below.
	if ( $desc ) {
		echo '<p class="description">' . esc_html( $desc ) . '</p>';
	}
	echo '</td></tr>';
}

function mf_sms_text_input( $name, $value, $type = 'text', $ltr = false ) {
	return sprintf(
		'<input type="%1$s" class="regular-text" name="mirrorfa_sms[%2$s]" value="%3$s"%4$s>',
		esc_attr( $type ),
		esc_attr( $name ),
		esc_attr( $value ),
		$ltr ? ' dir="ltr"' : ''
	);
}

function mf_sms_textarea( $name, $value, $rows = 4 ) {
	return sprintf(
		'<textarea class="large-text" rows="%1$d" name="mirrorfa_sms[%2$s]">%3$s</textarea>',
		intval( $rows ),
		esc_attr( $name ),
		esc_textarea( $value )
	);
}

function mf_sms_checkbox( $name, $value, $label ) {
	return sprintf(
		'<label class="mf-sms-check"><input type="hidden" name="mirrorfa_sms[%1$s]" value=""><input type="checkbox" name="mirrorfa_sms[%1$s]" value="1" %2$s> %3$s</label>',
		esc_attr( $name ),
		checked( $value, '1', false ),
		esc_html( $label )
	);
}

/* ── Settings page ─────────────────────────────────────────────── */

function mf_sms_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s     = mf_sms_settings();
	$last  = get_option( 'mirrorfa_sms_last' );
	$inbox = get_option( 'mirrorfa_sms_inbox', array() );
	$cb    = mf_sms_callback_url();
	$triggers = array(
		array( 'auto_prereg_on', 'auto_prereg_text', 'خوش‌آمد به پیش‌ثبت‌نام‌کننده', 'متغیرها: {name} {phone} {ref} {site}' ),
		array( 'auto_prereg_admin_on', 'auto_prereg_admin_text', 'اعلان پیش‌ثبت‌نام جدید به مدیر', 'متغیرها: {name} {phone} {ref} {site}' ),
		array( 'auto_contact_on', 'auto_contact_text', 'اعلان فرم تماس به مدیر', 'متغیرها: {name} {contact} {phone} {topic} {message} {site}' ),
		array( 'auto_reply_on', 'auto_reply_text', 'جواب خودکار به فرم تماس', 'متغیرها: {name} {topic} {site}' ),
	);
	?>
	<div class="wrap">
		<h1>پیامک MIRRORFA — تنظیمات وب‌سرویس مانوچ (Manooch)</h1>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>تنظیمات پیامک ذخیره شد.</p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mirrorfa_sms_save">
			<?php wp_nonce_field( 'mirrorfa_sms_save' ); ?>
			<table class="form-table" role="presentation">
				<tr><th colspan="2"><h2 style="margin:0">اتصال وب‌سرویس</h2></th></tr>
				<?php
				mf_sms_field_row( 'آدرس وب‌سرویس (Base URL)', mf_sms_text_input( 'api_base', $s['api_base'], 'text', true ), 'پیش‌فرض: https://sms.manooch.site' );
				mf_sms_field_row( 'توکن دسترسی (Bearer Token)', mf_sms_text_input( 'api_token', $s['api_token'], 'password', true ) );
				mf_sms_field_row( 'شماره خط (Line)', mf_sms_text_input( 'line', $s['line'], 'text', true ) );
				mf_sms_field_row( 'کلید امضای Callback (HMAC SHA-256)', mf_sms_text_input( 'sign_key', $s['sign_key'], 'password', true ) );
				mf_sms_field_row( 'شماره موبایل مدیر', mf_sms_text_input( 'admin_phone', $s['admin_phone'], 'text', true ), 'برای ارسال اعلان‌ها و پیامک تست' );
				?>
				<tr><th colspan="2"><h2 style="margin:0">پیامک‌های خودکار</h2></th></tr>
				<tr>
					<th scope="row">فعال‌سازی کلی</th>
					<td><?php echo mf_sms_checkbox( 'auto_enabled', $s['auto_enabled'], 'ارسال خودکار پیامک فعال باشد (کلید اصلی)' ); ?></td>
				</tr>
				<?php foreach ( $triggers as $t ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $t[2] ); ?></th>
						<td>
							<?php echo mf_sms_checkbox( $t[0], $s[ $t[0] ], 'فعال' ); ?><br>
							<?php echo mf_sms_textarea( $t[1], $s[ $t[1] ], 4 ); ?>
							<p class="description"><?php echo esc_html( $t[3] ); ?></p>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'ذخیره تنظیمات پیامک' ); ?>
		</form>

		<h2>دریافتی و وضعیت</h2>
		<div class="mf-inbox">
			<div class="mf-inbox-row"><b>لینک کال‌بک (در پنل Manooch ثبت کنید):</b><br><span dir="ltr" style="user-select:all"><?php echo esc_html( $cb ); ?></span></div>
			<?php if ( is_array( $last ) && $last ) : ?>
				<div class="mf-inbox-row"><b>آخرین ارسال:</b> <?php echo esc_html( $last['status'] ); ?> · <?php echo esc_html( $last['time'] ); ?> · <?php echo esc_html( $last['msg'] ); ?><?php echo isset( $last['id'] ) ? ' · id: ' . esc_html( $last['id'] ) : ''; ?></div>
			<?php else : ?>
				<div class="mf-inbox-row"><b>آخرین ارسال:</b> هنوز ارسالی ثبت نشده است.</div>
			<?php endif; ?>
			<div class="mf-inbox-list">
				<?php if ( empty( $inbox ) ) : ?>
					<div class="mf-inbox-empty">پیام دریافتی (ورودی/کال‌بک) هنوز ثبت نشده است.</div>
				<?php else : ?>
					<?php foreach ( $inbox as $it ) : ?>
						<div class="mf-inbox-item"><div class="t"><?php echo esc_html( $it['time'] ); ?> · <?php echo esc_html( $it['kind'] ); ?></div><div><?php echo esc_html( $it['text'] ); ?></div></div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<p><button type="button" class="button button-primary" id="mf-sms-test">ارسال پیامک تست به شماره مدیر</button></p>
		</div>
	</div>
	<?php
}

/* ── Prereg list page ──────────────────────────────────────────── */

/** ASCII digits → Persian digits (۰–۹). */
function mf_fa_num( $s ) {
	return strtr( (string) $s, array(
		'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
		'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
	) );
}

/** Avatar initials from a name («علی رضایی» → «ع‌ر»). */
function mf_prereg_initials( $name ) {
	$name = trim( (string) $name );
	if ( '' === $name ) {
		return '؟';
	}
	$words = preg_split( '/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY );
	if ( is_array( $words ) && count( $words ) >= 2 ) {
		return mb_substr( $words[0], 0, 1 ) . "\u{200C}" . mb_substr( $words[ count( $words ) - 1 ], 0, 1 );
	}
	return mb_substr( $name, 0, 2 );
}

function mf_sms_prereg_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$pf     = $wpdb->prefix . 'mirrorfa_prereg';
	$labels = array( 'new' => 'جدید', 'contacted' => 'تماس گرفته', 'done' => 'انجام شده', 'rejected' => 'رد شده' );
	$stat   = array_fill_keys( array_keys( $labels ), 0 );
	$g      = $wpdb->get_results( "SELECT status, COUNT(*) c FROM {$pf} GROUP BY status", OBJECT_K );
	foreach ( (array) $g as $sk => $so ) {
		if ( isset( $stat[ $sk ] ) ) {
			$stat[ $sk ] = (int) $so->c;
		}
	}
	$total  = array_sum( $stat );
	$cutoff = wp_date( 'Y-m-d H:i:s', time() - 7 * DAY_IN_SECONDS );
	$week   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$pf} WHERE created_at >= %s", $cutoff ) );
	$rows   = $wpdb->get_results( "SELECT * FROM {$pf} ORDER BY id DESC LIMIT 300" );
	$export = esc_url( rest_url( 'mirrorfa/v1/prereg/export' ) . '?_wpnonce=' . wp_create_nonce( 'wp_rest' ) );
	$now    = wp_date( 'Y-m-d H:i:s' );
	$shown  = min( 9, count( $rows ) );

	// Avatar gradients — same palette as the approved mockup.
	$gradients = array(
		'from-blue-500 to-indigo-500',
		'from-rose-400 to-orange-400',
		'from-emerald-400 to-teal-500',
		'from-violet-400 to-purple-500',
		'from-sky-400 to-blue-500',
		'from-fuchsia-400 to-pink-500',
		'from-orange-400 to-amber-500',
		'from-cyan-400 to-teal-500',
		'from-slate-400 to-slate-600',
	);
	?>
	<div class="wrap mf-prereg-root">
		<div class="max-w-[1400px] w-full mx-auto p-6 lg:p-8">

			<!-- Page head -->
			<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
				<div>
					<div class="flex items-center gap-2 text-[12.5px] text-slate-400 mb-1">
						<span>wp-admin</span>
						<svg class="w-3 h-3 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
						<span class="text-slate-500 font-medium">پیش‌ثبت‌نام‌ها</span>
					</div>
					<h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight">پیش‌ثبت‌نام‌ها</h1>
					<p class="text-[13.5px] text-slate-500 mt-1">مدیریت و پیگیری ثبت‌نام‌های فرم سایت — بروزرسانی لحظه‌ای</p>
				</div>
				<div class="flex items-center gap-2.5">
					<span id="mf-last-update" class="text-[12.5px] text-slate-400 num" data-now="<?php echo esc_attr( $now ); ?>">آخرین بروزرسانی: <?php echo esc_html( $now ); ?></span>
					<button type="button" id="mf-prereg-refresh" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[13px] font-medium text-slate-600 shadow-card hover:bg-slate-50 transition">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
						بروزرسانی
					</button>
				</div>
			</div>

			<!-- Stat cards -->
			<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
				<div class="lg:col-span-1 col-span-2 rounded-2xl p-5 text-white shadow-[0_10px_30px_rgba(79,70,229,.35)] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-600 relative overflow-hidden">
					<div class="absolute -left-8 -top-8 w-32 h-32 rounded-full bg-white/10"></div>
					<div class="absolute -left-4 -bottom-10 w-28 h-28 rounded-full bg-white/5"></div>
					<div class="flex items-center justify-between relative">
						<span class="text-[13px] font-medium text-indigo-100">کل پیش‌ثبت‌نام‌ها</span>
						<span class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 100-8 4 4 0 000 8zm6-4a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM7 8a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
						</span>
					</div>
					<div class="text-[38px] font-extrabold num leading-tight mt-2 relative"><?php echo mf_fa_num( $total ); ?></div>
					<div class="flex items-center gap-2 mt-1 relative">
						<span class="text-[11.5px] bg-white/20 rounded-full px-2.5 py-0.5 num">+<?php echo mf_fa_num( $week ); ?> این هفته</span>
						<span class="text-[11.5px] text-indigo-200">از ابتدای راه‌اندازی</span>
					</div>
				</div>
				<?php
				$cards = array(
					array( 'new', 'جدید', 'نیازمند پیگیری', 'bg-blue-50 text-blue-600', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9' ),
					array( 'contacted', 'تماس گرفته', 'در حال مکالمه', 'bg-amber-50 text-amber-600', 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z' ),
					array( 'done', 'انجام شده', 'ثبت‌نام قطعی', 'bg-emerald-50 text-emerald-600', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z' ),
					array( 'rejected', 'رد شده', 'عدم پذیرش', 'bg-rose-50 text-rose-600', 'M10 14l2-2m0 0l2-2m-2 2l2-2m-2 2l-2-2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' ),
				);
				foreach ( $cards as $c ) :
					?>
					<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card hover:shadow-cardhover hover:-translate-y-0.5 transition duration-200">
						<div class="flex items-center justify-between">
							<span class="text-[13px] font-medium text-slate-500"><?php echo esc_html( $c[1] ); ?></span>
							<span class="w-9 h-9 rounded-xl <?php echo esc_attr( $c[3] ); ?> flex items-center justify-center">
								<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo esc_attr( $c[4] ); ?>"/></svg>
							</span>
						</div>
						<div class="text-[30px] font-extrabold text-slate-900 num leading-tight mt-2"><?php echo mf_fa_num( $stat[ $c[0] ] ); ?></div>
						<div class="text-[12px] text-slate-400 mt-0.5"><?php echo esc_html( $c[2] ); ?></div>
					</div>
					<?php
				endforeach;
				?>
			</div>

			<!-- Table card -->
			<div class="rounded-2xl bg-white border border-slate-200 shadow-card overflow-hidden">

				<!-- Toolbar -->
				<div class="flex flex-wrap items-center gap-3 px-5 py-4 border-b border-slate-100 bg-slate-50/60">
					<h2 class="text-[15px] font-bold text-slate-800 ml-2">لیست ثبت‌نام‌ها</h2>
					<span id="mf-count-pill" class="text-[12px] bg-white border border-slate-200 text-slate-500 rounded-full px-2.5 py-0.5 num">نمایش <?php echo mf_fa_num( $shown ); ?> از <?php echo mf_fa_num( $total ); ?></span>
					<div class="mr-auto flex flex-wrap items-center gap-2.5">
						<div class="relative">
							<svg class="w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
							<input type="text" id="mf-prereg-search" placeholder="جستجو در نام، شماره، کد…" class="w-56 text-[13px] rounded-lg border border-slate-200 bg-white py-2 pr-9 pl-3 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition">
						</div>
						<select id="mf-prereg-filter" class="text-[13px] rounded-lg border border-slate-200 bg-white py-2 px-3 text-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 cursor-pointer">
							<option value="">همه وضعیت‌ها</option>
							<option value="new">جدید</option>
							<option value="contacted">تماس گرفته</option>
							<option value="done">انجام شده</option>
							<option value="rejected">رد شده</option>
						</select>
						<a href="<?php echo $export; ?>" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[13px] font-medium text-slate-600 shadow-sm hover:bg-slate-50 transition">
							<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
							خروجی CSV
						</a>
					</div>
				</div>

				<!-- Table -->
				<div class="overflow-x-auto">
					<table class="w-full min-w-[1080px] text-[13.5px]">
						<thead>
							<tr class="bg-white text-slate-500 text-[12.5px] font-semibold">
								<th class="text-right px-5 py-3.5 border-b border-slate-100">ردیف</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">تاریخ</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">نام و نام خانوادگی</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">شماره تماس</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">کد پیگیری</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">جزئیات</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">یادداشت</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">پیامک</th>
								<th class="text-right px-4 py-3.5 border-b border-slate-100">وضعیت</th>
							</tr>
						</thead>
						<tbody class="num">
							<?php if ( empty( $rows ) ) : ?>
								<tr><td colspan="9" class="px-5 py-10 text-center text-slate-400 text-[13px]">هنوز پیش‌ثبت‌نامی ثبت نشده است. پس از ثبت فرم پیش‌ثبت‌نام در سایت، اینجا نمایش داده می‌شود.</td></tr>
							<?php else : ?>
								<?php
								$i = 0;
								foreach ( $rows as $r ) :
									$i++;
									$status = isset( $labels[ $r->status ] ) ? $r->status : 'new';
									$bits   = array();
									if ( $r->handle ) {
										$bits[] = 'آیدی: ' . $r->handle;
									}
									if ( $r->budget ) {
										$bits[] = 'بودجه: ' . mf_fa_num( str_replace( ',', '٬', $r->budget ) );
									}
									if ( $r->exp ) {
										$bits[] = 'سوابق: ' . mf_fa_num( $r->exp );
									}
									$grad = $gradients[ ( crc32( (string) $r->name ) & 0x7fffffff ) % count( $gradients ) ];
									$nm   = trim( (string) $r->name );
									?>
									<tr data-id="<?php echo (int) $r->id; ?>" class="hover:bg-indigo-50/40 transition<?php echo ( $i % 2 === 0 ) ? ' bg-slate-50/40' : ''; ?>">
										<td class="px-5 py-3.5 border-b border-slate-50 text-slate-400"><?php echo mf_fa_num( $r->id ); ?></td>
										<td class="px-4 py-3.5 border-b border-slate-50 whitespace-nowrap">
											<div class="font-medium text-slate-700 mf-jdate" data-t="<?php echo esc_attr( $r->created_at ); ?>"><?php echo esc_html( $r->created_at ); ?></div>
											<div class="text-[11.5px] text-slate-400 mf-jtime" data-t="<?php echo esc_attr( $r->created_at ); ?>"><?php echo esc_html( substr( (string) $r->created_at, 11, 5 ) ); ?></div>
										</td>
										<td class="px-4 py-3.5 border-b border-slate-50">
											<div class="flex items-center gap-2.5">
												<span class="w-8 h-8 rounded-full bg-gradient-to-br <?php echo esc_attr( $grad ); ?> text-white text-[11.5px] font-bold flex items-center justify-center shrink-0"><?php echo esc_html( mf_prereg_initials( $nm ) ); ?></span>
												<?php if ( '' !== $nm ) : ?>
													<span class="font-semibold text-slate-800"><?php echo esc_html( $nm ); ?></span>
												<?php else : ?>
													<span class="text-slate-300">—</span>
												<?php endif; ?>
											</div>
										</td>
										<td class="px-4 py-3.5 border-b border-slate-50 whitespace-nowrap text-slate-600" dir="ltr" style="text-align:right"><?php echo $r->phone ? esc_html( $r->phone ) : '—'; ?></td>
										<td class="px-4 py-3.5 border-b border-slate-50"><?php if ( $r->ref ) : ?><span class="bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-md px-2 py-0.5 text-[12px] font-semibold tracking-wide"><?php echo esc_html( $r->ref ); ?></span><?php else : ?><span class="text-slate-300">—</span><?php endif; ?></td>
										<td class="px-4 py-3.5 border-b border-slate-50 text-slate-500 text-[12.5px]"><?php echo $bits ? esc_html( mf_fa_num( implode( ' · ', $bits ) ) ) : '<span class="text-slate-300">—</span>'; ?></td>
										<td class="px-4 py-3.5 border-b border-slate-50<?php echo $r->note ? ' text-slate-500 text-[12.5px] max-w-[200px] truncate' : ' text-slate-300'; ?>"<?php echo $r->note ? ' title="' . esc_attr( $r->note ) . '"' : ''; ?>><?php echo $r->note ? esc_html( $r->note ) : '—'; ?></td>
										<td class="px-4 py-3.5 border-b border-slate-50"><?php if ( $r->sms ) : ?><span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full px-2.5 py-0.5 text-[11.5px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>ارسال شد</span><?php else : ?><span class="text-slate-300">—</span><?php endif; ?></td>
										<td class="px-4 py-3.5 border-b border-slate-50">
											<div class="mf-status-wrap">
												<select class="mf-prereg-status" aria-label="وضعیت">
													<?php foreach ( $labels as $v => $l ) : ?>
														<option value="<?php echo esc_attr( $v ); ?>"<?php selected( $status, $v ); ?>><?php echo esc_html( $l ); ?></option>
													<?php endforeach; ?>
												</select>
												<button type="button" tabindex="-1" class="mf-status-btn mf-status-<?php echo esc_attr( $status ); ?>">
													<span class="mf-status-lbl"><?php echo esc_html( $labels[ $status ] ); ?></span>
													<svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 9l6 6 6-6"/></svg>
												</button>
											</div>
										</td>
									</tr>
									<?php
								endforeach;
								?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>

				<!-- Footer / pagination -->
				<div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 bg-slate-50/60 border-t border-slate-100">
					<span id="mf-range" class="text-[12.5px] text-slate-400 num" data-total="<?php echo (int) $total; ?>"><?php echo $rows ? 'نمایش ۱–' . mf_fa_num( $shown ) . ' از ' . mf_fa_num( $total ) . ' ثبت‌نام · بروزرسانی خودکار' : 'نمایش ۰ از ' . mf_fa_num( $total ) . ' ثبت‌نام · بروزرسانی خودکار'; ?></span>
					<div id="mf-pagination" class="flex items-center gap-1.5"></div>
				</div>
			</div>

		</div>
	</div>
	<?php
}
