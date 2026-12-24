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
	// Compiled Tailwind (local file, no CDN) — powers both plugin pages (approved mockups).
	// Font: Shazde (the website's face) is self-hosted via admin.css @font-face.
	wp_enqueue_style( 'mirrorfa-sms-tailwind', MF_SMS_URL . 'admin/tailwind.css', array(), MF_SMS_VER );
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

/* ── Settings page (approved mockup design/sms-ui.html) ────────── */

function mf_sms_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s     = mf_sms_settings();
	$last  = get_option( 'mirrorfa_sms_last' );
	$last  = is_array( $last ) ? $last : null;
	$inbox = get_option( 'mirrorfa_sms_inbox', array() );
	$inbox = is_array( $inbox ) ? $inbox : array();
	$cb    = mf_sms_callback_url();

	$triggers = array(
		array( 'auto_prereg_on', 'auto_prereg_text', 'خوش‌آمد به پیش‌ثبت‌نام‌کننده', array( '{name}', '{phone}', '{ref}', '{site}' ) ),
		array( 'auto_prereg_admin_on', 'auto_prereg_admin_text', 'اعلان پیش‌ثبت‌نام جدید به مدیر', array( '{name}', '{phone}', '{ref}', '{site}' ) ),
		array( 'auto_contact_on', 'auto_contact_text', 'اعلان فرم تماس به مدیر', array( '{name}', '{contact}', '{phone}', '{topic}', '{message}', '{site}' ) ),
		array( 'auto_reply_on', 'auto_reply_text', 'جواب خودکار به فرم تماس', array( '{name}', '{topic}', '{site}' ) ),
	);
	$auto_on = 0;
	foreach ( $triggers as $t ) {
		if ( '1' === (string) $s[ $t[0] ] ) {
			$auto_on++;
		}
	}
	$connected = ( '' !== (string) $s['api_token'] && '' !== (string) $s['line'] );
	$last_ok   = ( $last && isset( $last['status'] ) && 'ok' === $last['status'] );
	$has_phone = ( '' !== (string) $s['admin_phone'] );
	$last_time = ( $last && ! empty( $last['time'] ) ) ? (string) $last['time'] : '';
	?>
	<div class="wrap mf-sms-root">
		<div class="max-w-[1400px] w-full mx-auto p-6 lg:p-8">

			<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p>تنظیمات پیامک ذخیره شد.</p></div>
			<?php endif; ?>

			<!-- Page head -->
			<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
				<div>
					<div class="flex items-center gap-2 text-[12.5px] text-slate-400 mb-1">
						<span>wp-admin</span>
						<svg class="w-3 h-3 rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
						<span class="text-slate-500 font-medium">پیامک MIRRORFA</span>
					</div>
					<h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight">پیامک MIRRORFA</h1>
					<p class="text-[13.5px] text-slate-500 mt-1">اتصال وب‌سرویس مانوچ، پیامک‌های خودکار و دریافتی‌ها — تنظیمات و پایش</p>
				</div>
				<div class="flex items-center gap-2.5">
					<button type="button" class="mf-sms-test inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[13px] font-medium text-slate-600 shadow-card hover:bg-slate-50 transition">
						<svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
						ارسال تست
					</button>
					<button type="submit" form="mf-sms-form" class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-br from-indigo-600 to-violet-600 text-white px-4 py-2 text-[13px] font-semibold shadow-[0_6px_16px_rgba(79,70,229,.3)] hover:opacity-95 transition">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
						ذخیره تنظیمات
					</button>
				</div>
			</div>

			<!-- Stat cards -->
			<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">

				<!-- Primary: service status -->
				<div class="lg:col-span-1 col-span-2 rounded-2xl p-5 text-white shadow-[0_10px_30px_rgba(79,70,229,.35)] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-600 relative overflow-hidden">
					<div class="absolute -left-8 -top-8 w-32 h-32 rounded-full bg-white/10"></div>
					<div class="absolute -left-4 -bottom-10 w-28 h-28 rounded-full bg-white/5"></div>
					<div class="flex items-center justify-between relative">
						<span class="text-[13px] font-medium text-indigo-100">وضعیت سرویس پیامک</span>
						<span class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
						</span>
					</div>
					<div class="<?php echo $connected ? 'text-[38px]' : 'text-[19px]'; ?> font-extrabold num leading-tight mt-2 relative"><?php echo $connected ? 'متصل' : 'پیکربندی ناقص'; ?></div>
					<div class="flex items-center gap-2 mt-1 relative flex-wrap">
						<?php if ( $last ) : ?>
							<span class="text-[11.5px] bg-white/20 rounded-full px-2.5 py-0.5 num">آخرین ارسال: <?php echo $last_ok ? 'موفق' : 'خطا'; ?></span>
						<?php else : ?>
							<span class="text-[11.5px] bg-white/20 rounded-full px-2.5 py-0.5">ارسالی ثبت نشده</span>
						<?php endif; ?>
						<span class="text-[11.5px] text-indigo-200"><?php echo $connected ? 'مانوچ · خط فعال' : 'توکن/خط تنظیم نشده'; ?></span>
					</div>
				</div>

				<!-- Received -->
				<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card hover:shadow-cardhover hover:-translate-y-0.5 transition duration-200">
					<div class="flex items-center justify-between">
						<span class="text-[13px] font-medium text-slate-500">دریافتی‌ها</span>
						<span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 6l-10 7L2 6"/></svg>
						</span>
					</div>
					<div class="text-[30px] font-extrabold text-slate-900 num leading-tight mt-2"><?php echo mf_fa_num( count( $inbox ) ); ?></div>
					<div class="text-[12px] text-slate-400 mt-0.5">ورودی و کال‌بک</div>
				</div>

				<!-- Auto modules -->
				<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card hover:shadow-cardhover hover:-translate-y-0.5 transition duration-200">
					<div class="flex items-center justify-between">
						<span class="text-[13px] font-medium text-slate-500">ماژول خودکار</span>
						<span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
						</span>
					</div>
					<div class="text-[30px] font-extrabold text-slate-900 num leading-tight mt-2"><?php echo mf_fa_num( $auto_on ); ?>/<?php echo mf_fa_num( count( $triggers ) ); ?></div>
					<div class="text-[12px] text-slate-400 mt-0.5">پیامک خودکار فعال</div>
				</div>

				<!-- Last send -->
				<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card hover:shadow-cardhover hover:-translate-y-0.5 transition duration-200">
					<div class="flex items-center justify-between">
						<span class="text-[13px] font-medium text-slate-500">آخرین ارسال</span>
						<span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
						</span>
					</div>
					<div class="text-[30px] font-extrabold text-slate-900 leading-tight mt-2"><?php echo $last ? ( $last_ok ? 'موفق' : 'خطا' ) : '—'; ?></div>
					<div class="text-[12px] text-slate-400 mt-0.5 num">
						<?php if ( $last_time ) : ?>
							<span class="mf-jdate" data-t="<?php echo esc_attr( $last_time ); ?>"><?php echo esc_html( substr( $last_time, 0, 10 ) ); ?></span> — <span class="mf-jtime" data-t="<?php echo esc_attr( $last_time ); ?>"><?php echo esc_html( substr( $last_time, 11, 5 ) ); ?></span><?php echo isset( $last['id'] ) && '' !== (string) $last['id'] ? ' · id ' . mf_fa_num( $last['id'] ) : ''; ?>
						<?php else : ?>
							هنوز ارسالی ثبت نشده
						<?php endif; ?>
					</div>
				</div>

				<!-- Test send -->
				<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card hover:shadow-cardhover hover:-translate-y-0.5 transition duration-200">
					<div class="flex items-center justify-between">
						<span class="text-[13px] font-medium text-slate-500">پیامک تست</span>
						<span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
						</span>
					</div>
					<div class="text-[30px] font-extrabold text-slate-900 leading-tight mt-2"><?php echo $has_phone ? 'آماده' : '—'; ?></div>
					<div class="text-[12px] text-slate-400 mt-0.5"><?php echo $has_phone ? 'ارسال به شماره مدیر' : 'شماره مدیر تنظیم نشده'; ?></div>
				</div>
			</div>

			<!-- Content: form + inbox -->
			<div class="grid lg:grid-cols-[1.15fr_.85fr] gap-4 items-start">

				<form id="mf-sms-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="flex flex-col gap-4">
					<input type="hidden" name="action" value="mirrorfa_sms_save">
					<?php wp_nonce_field( 'mirrorfa_sms_save' ); ?>

					<!-- Connection card -->
					<div class="rounded-2xl bg-white border border-slate-200 shadow-card overflow-hidden">
						<div class="flex flex-wrap items-center gap-3 px-5 py-4 border-b border-slate-100 bg-slate-50/60">
							<h2 class="text-[15px] font-bold text-slate-800">اتصال وب‌سرویس</h2>
							<span class="mr-auto inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full px-2.5 py-0.5 text-[11.5px] font-semibold">
								<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
								Manooch API
							</span>
						</div>
						<div class="p-5 grid sm:grid-cols-2 gap-4">
							<div>
								<label class="block text-[13px] font-semibold text-slate-600 mb-1.5" for="mf-api-base">آدرس وب‌سرویس (Base URL)</label>
								<input type="text" id="mf-api-base" dir="ltr" name="mirrorfa_sms[api_base]" value="<?php echo esc_attr( $s['api_base'] ); ?>" class="w-full text-[13px] rounded-lg border border-slate-200 bg-white py-2 px-3 text-left focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition">
								<p class="text-[11.5px] text-slate-400 mt-1">پیش‌فرض: https://sms.manooch.site</p>
							</div>
							<div>
								<label class="block text-[13px] font-semibold text-slate-600 mb-1.5" for="mf-line">شماره خط (Line)</label>
								<input type="text" id="mf-line" dir="ltr" name="mirrorfa_sms[line]" value="<?php echo esc_attr( $s['line'] ); ?>" class="w-full text-[13px] rounded-lg border border-slate-200 bg-white py-2 px-3 text-left focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition num">
								<p class="text-[11.5px] text-slate-400 mt-1">خط فعال در پنل مانوچ</p>
							</div>
							<div>
								<label class="block text-[13px] font-semibold text-slate-600 mb-1.5" for="mf-api-token">توکن دسترسی (Bearer Token)</label>
								<div class="relative mf-pw-wrap">
									<input type="password" id="mf-api-token" dir="ltr" name="mirrorfa_sms[api_token]" value="<?php echo esc_attr( $s['api_token'] ); ?>" class="w-full text-[13px] rounded-lg border border-slate-200 bg-white py-2 pl-16 pr-3 text-left focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition">
									<button type="button" class="mf-pw-toggle absolute left-2 top-1/2 -translate-y-1/2 text-[11.5px] text-slate-400 hover:text-slate-600 px-2 py-1 rounded-md hover:bg-slate-100 transition">نمایش</button>
								</div>
							</div>
							<div>
								<label class="block text-[13px] font-semibold text-slate-600 mb-1.5" for="mf-sign-key">کلید امضای Callback (HMAC SHA-256)</label>
								<div class="relative mf-pw-wrap">
									<input type="password" id="mf-sign-key" dir="ltr" name="mirrorfa_sms[sign_key]" value="<?php echo esc_attr( $s['sign_key'] ); ?>" class="w-full text-[13px] rounded-lg border border-slate-200 bg-white py-2 pl-16 pr-3 text-left focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition">
									<button type="button" class="mf-pw-toggle absolute left-2 top-1/2 -translate-y-1/2 text-[11.5px] text-slate-400 hover:text-slate-600 px-2 py-1 rounded-md hover:bg-slate-100 transition">نمایش</button>
								</div>
							</div>
							<div class="sm:col-span-2">
								<label class="block text-[13px] font-semibold text-slate-600 mb-1.5" for="mf-admin-phone">شماره موبایل مدیر</label>
								<input type="text" id="mf-admin-phone" dir="ltr" name="mirrorfa_sms[admin_phone]" value="<?php echo esc_attr( $s['admin_phone'] ); ?>" class="w-full sm:w-72 text-[13px] rounded-lg border border-slate-200 bg-white py-2 px-3 text-left focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition num">
								<p class="text-[11.5px] text-slate-400 mt-1">برای ارسال اعلان‌ها و پیامک تست</p>
							</div>
						</div>
					</div>

					<!-- Auto SMS card -->
					<div class="rounded-2xl bg-white border border-slate-200 shadow-card overflow-hidden">
						<div class="flex flex-wrap items-center gap-3 px-5 py-4 border-b border-slate-100 bg-slate-50/60">
							<h2 class="text-[15px] font-bold text-slate-800">پیامک‌های خودکار</h2>
							<div class="mr-auto flex items-center gap-2.5">
								<span class="text-[12.5px] text-slate-500">ارسال خودکار فعال باشد (کلید اصلی)</span>
								<span class="text-[12.5px] <?php echo '1' === (string) $s['auto_enabled'] ? 'font-semibold text-emerald-600' : 'text-slate-400'; ?>"><?php echo '1' === (string) $s['auto_enabled'] ? 'فعال' : 'غیرفعال'; ?></span>
								<label class="relative inline-flex w-11 h-6 shrink-0 cursor-pointer">
									<input type="hidden" name="mirrorfa_sms[auto_enabled]" value="">
									<input type="checkbox" name="mirrorfa_sms[auto_enabled]" value="1" class="peer sr-only" <?php checked( $s['auto_enabled'], '1' ); ?>>
									<span class="absolute inset-0 rounded-full bg-slate-200 transition peer-checked:bg-emerald-500"></span>
									<span class="absolute top-0.5 right-0.5 w-5 h-5 rounded-full bg-white shadow-sm border border-slate-300 transition peer-checked:right-auto peer-checked:left-0.5 peer-checked:border-transparent"></span>
								</label>
							</div>
						</div>
						<?php foreach ( $triggers as $ti => $t ) : ?>
							<?php $on = ( '1' === (string) $s[ $t[0] ] ); ?>
							<div class="p-5<?php echo $ti < count( $triggers ) - 1 ? ' border-b border-slate-100' : ''; ?>">
								<div class="flex items-center justify-between gap-3 mb-2.5">
									<span class="text-[14px] font-semibold text-slate-800"><?php echo esc_html( $t[2] ); ?></span>
									<div class="flex items-center gap-2.5 shrink-0">
										<span class="text-[12.5px] <?php echo $on ? 'font-semibold text-emerald-600' : 'text-slate-400'; ?>"><?php echo $on ? 'فعال' : 'غیرفعال'; ?></span>
										<label class="relative inline-flex w-11 h-6 shrink-0 cursor-pointer">
											<input type="hidden" name="mirrorfa_sms[<?php echo esc_attr( $t[0] ); ?>]" value="">
											<input type="checkbox" name="mirrorfa_sms[<?php echo esc_attr( $t[0] ); ?>]" value="1" class="peer sr-only" <?php checked( $s[ $t[0] ], '1' ); ?>>
											<span class="absolute inset-0 rounded-full bg-slate-200 transition peer-checked:bg-emerald-500"></span>
											<span class="absolute top-0.5 right-0.5 w-5 h-5 rounded-full bg-white shadow-sm border border-slate-300 transition peer-checked:right-auto peer-checked:left-0.5 peer-checked:border-transparent"></span>
										</label>
									</div>
								</div>
								<textarea name="mirrorfa_sms[<?php echo esc_attr( $t[1] ); ?>]" rows="3" class="w-full text-[13px] leading-7 rounded-lg border border-slate-200 bg-white p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition resize-y"><?php echo esc_textarea( $s[ $t[1] ] ); ?></textarea>
								<div class="flex flex-wrap items-center gap-1.5 mt-2.5">
									<span class="text-[11.5px] text-slate-400 ml-1">متغیرها:</span>
									<?php foreach ( $t[3] as $v ) : ?>
										<span dir="ltr" class="bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-full px-2 py-0.5 text-[11px] font-medium"><?php echo esc_html( $v ); ?></span>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</form>

				<!-- Inbox card -->
				<div class="rounded-2xl bg-white border border-slate-200 shadow-card overflow-hidden">
					<div class="flex flex-wrap items-center gap-3 px-5 py-4 border-b border-slate-100 bg-slate-50/60">
						<h2 class="text-[15px] font-bold text-slate-800">دریافتی و وضعیت</h2>
						<span class="text-[12px] bg-white border border-slate-200 text-slate-500 rounded-full px-2.5 py-0.5 num"><?php echo mf_fa_num( count( $inbox ) ); ?> پیام</span>
					</div>
					<div class="p-5 flex flex-col gap-4">

						<!-- Callback URL -->
						<div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
							<div class="text-[12px] text-slate-500 mb-1.5">لینک کال‌بک (در پنل Manooch ثبت کنید):</div>
							<div class="flex items-center gap-2">
								<span id="mf-cb-url" dir="ltr" class="text-[12px] text-slate-700 select-all truncate"><?php echo esc_html( $cb ); ?></span>
								<button type="button" class="mf-copy-cb mr-auto shrink-0 inline-flex items-center gap-1 rounded-md border border-slate-200 bg-white px-2 py-1 text-[11.5px] text-slate-500 hover:text-slate-700 hover:bg-slate-50 transition">
									<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 9h-9a2 2 0 00-2 2v9a2 2 0 002 2h9a2 2 0 002-2v-9a2 2 0 00-2-2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
									کپی
								</button>
							</div>
						</div>

						<!-- Last send -->
						<?php if ( $last ) : ?>
							<div class="flex items-center gap-2 text-[13px] text-slate-600 flex-wrap">
								<span class="font-semibold text-slate-700">آخرین ارسال:</span>
								<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11.5px] font-semibold <?php echo $last_ok ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-rose-50 border border-rose-200 text-rose-700'; ?>">
									<span class="w-1.5 h-1.5 rounded-full <?php echo $last_ok ? 'bg-emerald-500' : 'bg-rose-500'; ?>"></span>
									<?php echo $last_ok ? 'موفق' : 'خطا'; ?>
								</span>
								<span class="text-[12.5px] text-slate-400 num"><span class="mf-jdate" data-t="<?php echo esc_attr( $last_time ); ?>"><?php echo esc_html( substr( $last_time, 0, 10 ) ); ?></span> — <span class="mf-jtime" data-t="<?php echo esc_attr( $last_time ); ?>"><?php echo esc_html( substr( $last_time, 11, 5 ) ); ?></span><?php echo isset( $last['id'] ) && '' !== (string) $last['id'] ? ' · id ' . mf_fa_num( $last['id'] ) : ''; ?></span>
								<?php if ( ! empty( $last['msg'] ) ) : ?>
									<span class="text-[12px] text-slate-400 max-w-[260px] truncate" title="<?php echo esc_attr( $last['msg'] ); ?>"><?php echo esc_html( $last['msg'] ); ?></span>
								<?php endif; ?>
							</div>
						<?php else : ?>
							<div class="text-[13px] text-slate-400">هنوز ارسالی ثبت نشده است.</div>
						<?php endif; ?>

						<!-- Inbox list -->
						<div class="flex flex-col gap-2.5">
							<?php if ( empty( $inbox ) ) : ?>
								<div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-4 text-center text-[12.5px] text-slate-400">پیام دریافتی (ورودی/کال‌بک) هنوز ثبت نشده است.</div>
							<?php else : ?>
								<?php foreach ( $inbox as $idx => $it ) : ?>
									<?php
									$kind      = isset( $it['kind'] ) ? (string) $it['kind'] : 'callback';
									$is_inbound = ( 'inbound' === $kind || 'ورودی' === $kind );
									$it_time   = isset( $it['time'] ) ? (string) $it['time'] : '';
									?>
									<div class="rounded-xl border border-slate-100 <?php echo ( $idx % 2 ) ? 'bg-white' : 'bg-slate-50/60'; ?> p-3.5">
										<div class="flex items-center gap-2 mb-1 flex-wrap">
											<?php if ( $it_time ) : ?>
												<span class="text-[11.5px] text-slate-400 num"><span class="mf-jdate" data-t="<?php echo esc_attr( $it_time ); ?>"><?php echo esc_html( substr( $it_time, 0, 10 ) ); ?></span> <span class="mf-jtime" data-t="<?php echo esc_attr( $it_time ); ?>"><?php echo esc_html( substr( $it_time, 11, 5 ) ); ?></span></span>
											<?php endif; ?>
											<span class="<?php echo $is_inbound ? 'bg-amber-50 border border-amber-100 text-amber-600' : 'bg-indigo-50 border border-indigo-100 text-indigo-600'; ?> rounded-full px-2 py-0.5 text-[10.5px] font-semibold"><?php echo $is_inbound ? 'ورودی' : 'کال‌بک'; ?></span>
											<?php if ( ! empty( $it['from'] ) ) : ?>
												<span dir="ltr" class="text-[11px] text-slate-400"><?php echo esc_html( $it['from'] ); ?></span>
											<?php endif; ?>
										</div>
										<div class="text-[12.5px] text-slate-600 leading-6"><?php echo esc_html( isset( $it['text'] ) ? $it['text'] : '' ); ?></div>
									</div>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>

						<!-- Test send -->
						<button type="button" class="mf-sms-test w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-gradient-to-br from-indigo-600 to-violet-600 text-white px-4 py-2.5 text-[13px] font-semibold shadow-[0_6px_16px_rgba(79,70,229,.3)] hover:opacity-95 transition">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
							ارسال پیامک تست به شماره مدیر
						</button>
					</div>
				</div>
			</div>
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
