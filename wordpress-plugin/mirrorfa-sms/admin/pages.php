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
	if ( false === strpos( $hook, 'mirrorfa-sms' ) ) {
		return;
	}
	if ( false !== strpos( $hook, 'mirrorfa-prereg' ) ) {
		// Compiled Tailwind (local file, no CDN) — powers the prereg page design.
		wp_enqueue_style( 'mirrorfa-sms-tailwind', MF_SMS_URL . 'admin/tailwind.css', array(), MF_SMS_VER );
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

function mf_sms_prereg_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$pf     = $wpdb->prefix . 'mirrorfa_prereg';
	$labels = array( 'new' => 'جدید', 'contacted' => 'تماس گرفته شد', 'done' => 'انجام شد', 'rejected' => 'رد شده' );
	$stat   = array_fill_keys( array_keys( $labels ), 0 );
	$g      = $wpdb->get_results( "SELECT status, COUNT(*) c FROM {$pf} GROUP BY status", OBJECT_K );
	foreach ( (array) $g as $sk => $so ) {
		if ( isset( $stat[ $sk ] ) ) {
			$stat[ $sk ] = (int) $so->c;
		}
	}
	$total = array_sum( $stat );
	$rows  = $wpdb->get_results( "SELECT * FROM {$pf} ORDER BY id DESC LIMIT 300" );
	$export = esc_url( rest_url( 'mirrorfa/v1/prereg/export' ) . '?_wpnonce=' . wp_create_nonce( 'wp_rest' ) );
	?>
	<div class="wrap">
		<h1>پیش‌ثبت‌نام‌ها</h1>

		<!-- Stat cards -->
		<div class="mf-stat-grid">
			<div class="mf-stat-card mf-stat-primary">
				<div class="mf-stat-label">کل پیش‌ثبت‌نام‌ها</div>
				<div class="mf-stat-value"><?php echo (int) $total; ?></div>
			</div>
			<div class="mf-stat-card">
				<div class="mf-stat-label"><span class="mf-dot mf-dot-new"></span>جدید</div>
				<div class="mf-stat-value mf-stat-dark"><?php echo (int) $stat['new']; ?></div>
			</div>
			<div class="mf-stat-card">
				<div class="mf-stat-label"><span class="mf-dot mf-dot-contact"></span>تماس گرفته</div>
				<div class="mf-stat-value mf-stat-dark"><?php echo (int) $stat['contacted']; ?></div>
			</div>
			<div class="mf-stat-card">
				<div class="mf-stat-label"><span class="mf-dot mf-dot-done"></span>انجام شده</div>
				<div class="mf-stat-value mf-stat-dark"><?php echo (int) $stat['done']; ?></div>
			</div>
			<div class="mf-stat-card">
				<div class="mf-stat-label"><span class="mf-dot mf-dot-rej"></span>رد شده</div>
				<div class="mf-stat-value mf-stat-dark"><?php echo (int) $stat['rejected']; ?></div>
			</div>
		</div>

		<!-- Table card -->
		<div class="mf-table-card">
			<div class="mf-table-toolbar">
				<h2 class="mf-table-title">آخرین ثبت‌نام‌ها <span class="mf-table-sub">(حداکثر ۳۰۰ ردیف)</span></h2>
				<a class="mf-btn-ghost" href="<?php echo $export; ?>">خروجی CSV (اکسل)</a>
			</div>
			<div class="mf-table-scroll">
				<table class="mf-table">
					<thead>
						<tr>
							<th>ردیف</th>
							<th>تاریخ</th>
							<th>نام</th>
							<th>شماره</th>
							<th>کد پیگیری</th>
							<th>جزئیات</th>
							<th>یادداشت</th>
							<th>پیامک</th>
							<th>وضعیت</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $rows ) ) : ?>
							<tr><td colspan="9" class="mf-table-empty">هنوز پیش‌ثبت‌نامی ثبت نشده است. پس از ثبت فرم پیش‌ثبت‌نام در سایت، اینجا نمایش داده می‌شود.</td></tr>
						<?php else : ?>
							<?php foreach ( $rows as $r ) : ?>
								<tr data-id="<?php echo (int) $r->id; ?>">
									<td class="mf-cell-num"><?php echo (int) $r->id; ?></td>
									<td class="mf-cell-nowrap"><?php echo esc_html( $r->created_at ); ?></td>
									<td class="mf-cell-name"><?php echo esc_html( $r->name ); ?></td>
									<td class="mf-cell-num" dir="ltr"><?php echo esc_html( $r->phone ); ?></td>
									<td class="mf-cell-ref"><?php echo esc_html( $r->ref ); ?></td>
									<td class="mf-cell-muted">
										<?php
										$bits = array();
										if ( $r->handle ) {
											$bits[] = 'آیدی: ' . $r->handle;
										}
										if ( $r->budget ) {
											$bits[] = 'بودجه: ' . $r->budget;
										}
										if ( $r->exp ) {
											$bits[] = 'سوابق: ' . $r->exp;
										}
										echo $bits ? esc_html( implode( ' · ', $bits ) ) : '—';
										?>
									</td>
									<td class="mf-cell-note" title="<?php echo esc_attr( $r->note ); ?>"><?php echo $r->note ? esc_html( $r->note ) : '—'; ?></td>
									<td><?php echo $r->sms ? '<span class="mf-badge-ok">ارسال شد</span>' : '<span class="mf-badge-none">—</span>'; ?></td>
									<td>
										<select class="mf-prereg-status" aria-label="وضعیت">
											<?php foreach ( $labels as $v => $l ) : ?>
												<option value="<?php echo esc_attr( $v ); ?>"<?php selected( $r->status, $v ); ?>><?php echo esc_html( $l ); ?></option>
											<?php endforeach; ?>
										</select>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
		<p class="description">با تغییر منوی «وضعیت»، وضعیت هر ردیف بی‌درنگ ذخیره می‌شود.</p>
	</div>
	<?php
}
