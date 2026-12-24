<?php
/**
 * MIRRORFA — content panel: one cohesive, styled admin page with tabs per section.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Panel schema: tabs → fields.
 * Field types: text | textarea | textarea_html | url | email | number | color | image | video | select | checkbox | repeater | order
 */
function mf_admin_schema() {
	$img = array(
		'type' => 'image',
		'desc' => 'از کتابخانه رسانه انتخاب کنید',
	);

	return array(

		'general' => array(
			'title'  => 'تنظیمات عمومی',
			'icon'   => 'gear',
			'desc'   => 'هویت سایت، لینک‌ها و تنظیمات اتصال',
			'fields' => array(
				'meta_title'         => array( 'type' => 'text', 'label' => 'عنوان صفحه (Title مرورگر)' ),
				'meta_desc'          => array( 'type' => 'textarea', 'label' => 'توضیح متا (Meta Description)', 'rows' => 2 ),
				'logo'               => array_merge( $img, array( 'label' => 'لوگو / نشان سایت' ) ),
				'favicon_ico'        => array( 'type' => 'text', 'label' => 'مسیر favicon.ico', 'desc' => 'مثلاً favicon.ico در ریشه سایت' ),
				'favicon_png'        => array( 'type' => 'text', 'label' => 'مسیر favicon PNG (32px)' ),
				'apple_icon'         => array( 'type' => 'text', 'label' => 'مسیر apple-touch-icon (180px)' ),
				'theme_color'        => array( 'type' => 'color', 'label' => 'رنگ تم مرورگر (theme-color)' ),
				'copy_trade_url'     => array( 'type' => 'url', 'label' => 'لینک شروع کپی‌ترید (ثبت‌نام بروکر)' ),
				'copy_user_pct'      => array( 'type' => 'text', 'label' => 'سهم کاربر از سود' ),
				'copy_fee_pct'       => array( 'type' => 'text', 'label' => 'کارمزد پلتفرم' ),
				'copy_risk'          => array( 'type' => 'text', 'label' => 'ریسک هدف هر معامله' ),
				'copy_dd'            => array( 'type' => 'text', 'label' => 'سقف افت مجاز' ),
				'broker_name'        => array( 'type' => 'text', 'label' => 'نام بروکر همکار' ),
				'broker_subtitle'    => array( 'type' => 'text', 'label' => 'زیرنویس بروکر' ),
				'broker_initial'     => array( 'type' => 'text', 'label' => 'حروف اول لوگوی بروکر (تک‌حرفی)' ),
				'broker_logo'        => array_merge( $img, array( 'label' => 'لوگوی بروکر' ) ),
				'broker_signup_url'  => array( 'type' => 'url', 'label' => 'لینک ثبت‌نام بروکر' ),
				'broker_account_type'=> array( 'type' => 'text', 'label' => 'نوع حساب پیشنهادی' ),
				'broker_min_deposit' => array( 'type' => 'text', 'label' => 'پورتال/شارژ (نمایشی)' ),
				'live_schedule'      => array( 'type' => 'text', 'label' => 'زمان‌بندی لایو ترید' ),
				'telegram_handle'    => array( 'type' => 'text', 'label' => 'هندل تلگرام (نمایشی)' ),
				'telegram_url'       => array( 'type' => 'url', 'label' => 'لینک کانال تلگرام' ),
				'instagram_handle'   => array( 'type' => 'text', 'label' => 'هندل اینستاگرام (نمایشی)' ),
				'instagram_url'      => array( 'type' => 'url', 'label' => 'لینک پیج اینستاگرام' ),
				'email'              => array( 'type' => 'email', 'label' => 'ایمیل رسمی' ),
				'form_endpoint'      => array( 'type' => 'url', 'label' => 'اندپوینت API فرم تماس', 'desc' => 'اختیاری — خالی = حالت دمو' ),
				'prereg_endpoint'    => array( 'type' => 'url', 'label' => 'اندپوینت API پیش‌ثبت‌نام', 'desc' => 'اختیاری — خالی = حالت دمو' ),
			),
		),

		'sections' => array(
			'title'  => 'ترتیب سکشن‌ها',
			'icon'   => 'order',
			'desc'   => 'جایگاه سکشن‌ها را در صفحه اصلی بالا و پایین ببرید — اولین ردیف، بالاترین بخش صفحه است',
			'fields' => array(
				'order' => array(
					'type'    => 'order',
					'label'   => 'ترتیب نمایش سکشن‌ها',
					'desc'    => 'با دکمه‌های ▲ و ▼ جابه‌جا کنید؛ همه سکشن‌ها همیشه نمایش داده می‌شوند',
					'allowed' => array( 'hero', 'broker', 'tutorials', 'control', 'live', 'testimonials', 'contact', 'faq' ),
					'labels'  => array(
						'hero'         => 'سکشن هیرو (اصلی)',
						'broker'       => 'بروکر همکار',
						'tutorials'    => 'ویدئوهای آموزشی',
						'control'      => 'کنترل و ریسک',
						'live'         => 'لایو ترید',
						'testimonials' => 'رضایت مشتریان',
						'contact'      => 'ارتباط با ما',
						'faq'          => 'سوالات متداول',
					),
				),
			),
		),

		'nav' => array(
			'title'  => 'منو و ناوبری',
			'icon'   => 'menu',
			'desc'   => 'لینک‌ها و دکمه‌های نوار بالا و کشوی موبایل',
			'fields' => array(
				'nav_prereg'       => array( 'type' => 'text', 'label' => 'متن دکمه «پیش‌ثبت‌نام» (بالا)' ),
				'nav_cta'          => array( 'type' => 'text', 'label' => 'متن دکمه اصلی (بالا)' ),
				'nav_prereg_drawer' => array( 'type' => 'text', 'label' => 'متن دکمه پیش‌ثبت‌نام (کشوی موبایل)' ),
				'nav_cta_drawer'   => array( 'type' => 'text', 'label' => 'متن دکمه اصلی (کشوی موبایل)' ),
				'nav_links'        => array(
					'type'   => 'repeater',
					'label'  => 'لینک‌های منوی دسکتاپ',
					'fields' => array(
						'label' => array( 'type' => 'text', 'label' => 'متن' ),
						'url'   => array( 'type' => 'text', 'label' => 'لینک (#بخش یا https://)' ),
					),
				),
				'drawer_links'     => array(
					'type'   => 'repeater',
					'label'  => 'لینک‌های منوی موبایل (کشو)',
					'fields' => array(
						'label' => array( 'type' => 'text', 'label' => 'متن' ),
						'url'   => array( 'type' => 'text', 'label' => 'لینک' ),
					),
				),
			),
		),

		'hero' => array(
			'title'  => 'سکشن هیرو (اصلی)',
			'icon'   => 'star',
			'desc'   => 'تیتر، توضیح، دکمه‌ها و ترمینال نمایشی',
			'fields' => array(
				'kicker'        => array( 'type' => 'text', 'label' => 'متن بالای تیتر (قبل از بخش طلایی)' ),
				'kicker_strong' => array( 'type' => 'text', 'label' => 'بخش طلایی kicker' ),
				'h1'            => array( 'type' => 'text', 'label' => 'تیتر اصلی — بخش اول' ),
				'h1_accent'     => array( 'type' => 'text', 'label' => 'تیتر اصلی — بخش رنگی' ),
				'title_main'    => array( 'type' => 'text', 'label' => 'زیرتیتر — بخش اول' ),
				'title_accent'  => array( 'type' => 'text', 'label' => 'زیرتیتر — بخش رنگی' ),
				'en_tag'        => array( 'type' => 'text', 'label' => 'تگ انگلیسی' ),
				'desc'          => array( 'type' => 'textarea_html', 'label' => 'توضیح هیرو', 'rows' => 4 ),
				'cta1_label'    => array( 'type' => 'text', 'label' => 'متن دکمه «شروع کپی‌تریدینگ»' ),
				'cta2_label'    => array( 'type' => 'text', 'label' => 'متن دکمه «مشاهده آموزش‌ها»' ),
				'prereg_label'  => array( 'type' => 'text', 'label' => 'متن دکمه «پیش‌ثبت‌نام» هیرو' ),
				'trust'         => array(
					'type'   => 'repeater',
					'label'  => 'آیتم‌های اعتماد (زیر دکمه‌ها)',
					'fields' => array( 'text' => array( 'type' => 'text', 'label' => 'متن' ) ),
				),
				'term_title'    => array( 'type' => 'text', 'label' => 'عنوان ترمینال' ),
				'term_sub'      => array( 'type' => 'text', 'label' => 'زیرعنوان ترمینال' ),
				'term_live'     => array( 'type' => 'text', 'label' => 'بج «زنده» ترمینال' ),
				'stats'         => array(
					'type'   => 'repeater',
					'label'  => 'چیپ‌های آماری (زیر ترمینال)',
					'desc'    => 'افزودن، حذف و ویرایش آزاد — رنگ ردیف اول سبز، دوم آبی، سوم قرمز است',
					'fields' => array(
						'label' => array( 'type' => 'text', 'label' => 'برچسب' ),
						'value' => array( 'type' => 'text', 'label' => 'مقدار' ),
					),
				),
				'notif_title'   => array( 'type' => 'text', 'label' => 'عنوان باکس اعلان‌ها' ),
				'notif_tag'     => array( 'type' => 'text', 'label' => 'بج اعلان‌ها' ),
				'foot_note'     => array( 'type' => 'textarea', 'label' => 'یادداشت پایین ترمینال', 'rows' => 2 ),
				'notifications' => array(
					'type'   => 'repeater',
					'label'  => 'اعلان‌های بازتاب (استریم نوتیفیکیشن)',
					'fields' => array(
						'name'   => array( 'type' => 'text', 'label' => 'نام و فامیل' ),
						'avatar' => array( 'type' => 'image', 'label' => 'آواتار' ),
						'note'   => array( 'type' => 'text', 'label' => 'متن اعلان' ),
						'amount' => array( 'type' => 'text', 'label' => 'مبلغ' ),
						'pct'    => array( 'type' => 'text', 'label' => 'درصد' ),
						'time'   => array( 'type' => 'text', 'label' => 'زمان' ),
					),
				),
			),
		),

		'broker' => array(
			'title'  => 'سکشن بروکر همکار',
			'icon'   => 'briefcase',
			'desc'   => 'معرفی بروکر، مشخصات، مزایا و مراحل شروع',
			'fields' => array(
				'eyebrow'        => array( 'type' => 'text', 'label' => 'ابرچسب (eyebrow)' ),
				'title'          => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'            => array( 'type' => 'textarea_html', 'label' => 'توضیح سکشن', 'rows' => 3 ),
				'brand_title'    => array( 'type' => 'text', 'label' => 'عنوان کارت بروکر' ),
				'brand_desc'     => array( 'type' => 'textarea_html', 'label' => 'توضیح کارت بروکر', 'rows' => 3 ),
				'specs'          => array(
					'type'   => 'repeater',
					'label'  => 'مشخصات کارت بروکر',
					'desc'    => 'افزودن، حذف و ویرایش آزاد',
					'fields' => array(
						'label' => array( 'type' => 'text', 'label' => 'برچسب' ),
						'value' => array( 'type' => 'text', 'label' => 'مقدار' ),
					),
				),
				'feat_title'     => array( 'type' => 'text', 'label' => 'عنوان باکس مزایا' ),
				'features'       => array(
					'type'   => 'repeater',
					'label'  => 'مزایا (۴ کارت)',
					'fields' => array(
						'title' => array( 'type' => 'text', 'label' => 'عنوان' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'توضیح', 'rows' => 2 ),
					),
				),
				'cta_label'      => array( 'type' => 'text', 'label' => 'متن دکمه ثبت‌نام' ),
				'cta_video_label'=> array( 'type' => 'text', 'label' => 'متن دکمه ویدئو' ),
				'cta_hint'       => array( 'type' => 'textarea_html', 'label' => 'متن راهنمای زیر دکمه', 'rows' => 2 ),
				'steps'          => array(
					'type'   => 'repeater',
					'label'  => 'مراحل شروع (استریپ)',
					'fields' => array(
						'title' => array( 'type' => 'text', 'label' => 'عنوان مرحله' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'توضیح', 'rows' => 2 ),
					),
				),
			),
		),

		'tutorials' => array(
			'title'  => 'ویدئوهای آموزشی',
			'icon'   => 'play',
			'desc'   => 'کارت‌های ویدئو و مودال پخش',
			'fields' => array(
				'eyebrow' => array( 'type' => 'text', 'label' => 'ابرچسب' ),
				'title'   => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'     => array( 'type' => 'textarea', 'label' => 'توضیح سکشن', 'rows' => 2 ),
				'videos'  => array(
					'type'   => 'repeater',
					'label'  => 'ویدئوها',
					'fields' => array(
						'badge'     => array( 'type' => 'text', 'label' => 'بج (مثلاً: ویدئو ۰۱ · ثبت‌نام)' ),
						'title'     => array( 'type' => 'text', 'label' => 'عنوان کارت' ),
						'desc'      => array( 'type' => 'textarea_html', 'label' => 'توضیح', 'rows' => 3 ),
						'duration'  => array( 'type' => 'text', 'label' => 'مدت زمان' ),
						'cover'     => array( 'type' => 'image', 'label' => 'کاور' ),
						'video_url' => array( 'type' => 'video', 'label' => 'بارگذاری فایل ویدئو (mp4) از کتابخانه' ),
						'embed_url' => array( 'type' => 'url', 'label' => 'یا لینک iframe پخش (یوتیوب/آپارات/…)' ),
						'points'    => array( 'type' => 'textarea', 'label' => 'نکات کلیدی — هر خط یک مورد', 'rows' => 4 ),
					),
				),
			),
		),

		'control' => array(
			'title'  => 'کنترل و ریسک',
			'icon'   => 'shield',
			'desc'   => 'اصول کنترل کاربر، سلب مسئولیت و پیش‌نمایش توقف',
			'fields' => array(
				'eyebrow'     => array( 'type' => 'text', 'label' => 'ابرچسب' ),
				'title'       => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'         => array( 'type' => 'textarea', 'label' => 'توضیح سکشن', 'rows' => 3 ),
				'panel_title' => array( 'type' => 'text', 'label' => 'عنوان پنل اصول چهارگانه' ),
				'principles'  => array(
					'type'   => 'repeater',
					'label'  => '۴ اصل کنترل',
					'fields' => array(
						'title' => array( 'type' => 'text', 'label' => 'عنوان' ),
						'text'  => array( 'type' => 'textarea_html', 'label' => 'توضیح', 'rows' => 2 ),
					),
				),
				'disc_title'  => array( 'type' => 'text', 'label' => 'عنوان کارت سلب مسئولیت' ),
				'disc_sub'    => array( 'type' => 'text', 'label' => 'زیرعنوان کارت سلب مسئولیت' ),
				'disc_points' => array(
					'type'   => 'repeater',
					'label'  => 'بند‌های سلب مسئولیت',
					'fields' => array( 'text' => array( 'type' => 'textarea_html', 'label' => 'متن بند', 'rows' => 2 ) ),
				),
				'disc_footer' => array( 'type' => 'text', 'label' => 'جمع‌بندی پایین کارت' ),
				'sim_title'   => array( 'type' => 'text', 'label' => 'عنوان پیش‌نمایش توقف' ),
				'sim_desc'    => array( 'type' => 'textarea', 'label' => 'توضیح پیش‌نمایش', 'rows' => 2 ),
				'sim_btn'     => array( 'type' => 'text', 'label' => 'متن دکمه توقف' ),
			),
		),

		'live' => array(
			'title'  => 'لایو ترید',
			'icon'   => 'live',
			'desc'   => 'لینک اتاق لایو، پخش زنده، برنامه هفتگی، بنر و آرشیو نشست‌ها',
			'fields' => array(
				'title'           => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'             => array( 'type' => 'textarea_html', 'label' => 'توضیح سکشن', 'rows' => 3 ),
				'live_url'        => array( 'type' => 'url', 'label' => 'لینک اتاق/صفحه لایو ترید', 'desc' => 'Google Meet / Zoom / یوتیوب — خالی = پیام راهنما' ),
				'stream_url'      => array( 'type' => 'url', 'label' => 'آدرس پخش زنده (iframe)', 'desc' => 'لینک embed یوتیوب لایو، آپارات یا هر پخش‌کننده — خالی = بدون پخش زنده' ),
				'stream_title'    => array( 'type' => 'text', 'label' => 'عنوان باکس پخش زنده' ),
				'agenda'          => array(
					'type'   => 'repeater',
					'label'  => 'محورهای نشست (۳ آیتم)',
					'fields' => array(
						'title' => array( 'type' => 'text', 'label' => 'عنوان' ),
						'text'  => array( 'type' => 'text', 'label' => 'توضیح کوتاه' ),
					),
				),
				'rsvp_label'      => array( 'type' => 'text', 'label' => 'متن دکمه «شرکت در لایو بعدی»' ),
				'live_link_label' => array( 'type' => 'text', 'label' => 'متن دکمه لینک اتاق لایو' ),
				'banner'          => array( 'type' => 'image', 'label' => 'بنر نشست بعدی' ),
				'next_tag'        => array( 'type' => 'text', 'label' => 'بج زنده بنر' ),
				'next_gold'       => array( 'type' => 'text', 'label' => 'بج طلایی بنر' ),
				'next_title'      => array( 'type' => 'text', 'label' => 'عنوان نشست بعدی' ),
				'next_hint'       => array( 'type' => 'text', 'label' => 'راهنمای رزرو' ),
				'countdown_label' => array( 'type' => 'text', 'label' => 'برچسب شمارش معکوس' ),
				'timer_note'      => array( 'type' => 'text', 'label' => 'یادداشت زمان‌بندی' ),
				'chips'           => array(
					'type'   => 'repeater',
					'label'  => 'چیپ‌های زیر شمارش معکوس',
					'fields' => array( 'text' => array( 'type' => 'text', 'label' => 'متن' ) ),
				),
				'archive_title'   => array( 'type' => 'text', 'label' => 'عنوان آرشیو' ),
				'archive_tag'     => array( 'type' => 'text', 'label' => 'بج آرشیو' ),
				'trades'          => array(
					'type'   => 'repeater',
					'label'  => 'نشست‌های اخیر (آرشیو)',
					'fields' => array(
						'date'         => array( 'type' => 'text', 'label' => 'تاریخ' ),
						'title'        => array( 'type' => 'text', 'label' => 'عنوان' ),
						'pair'         => array( 'type' => 'text', 'label' => 'نماد' ),
						'duration'     => array( 'type' => 'text', 'label' => 'مدت' ),
						'result_type'  => array( 'type' => 'select', 'label' => 'نتیجه', 'options' => array( 'win' => 'سود', 'loss' => 'استاپ', 'be' => 'سربه‌سر' ) ),
						'result_label' => array( 'type' => 'text', 'label' => 'برچسب نتیجه (مثلاً +2.4R · سود)' ),
						'summary'      => array( 'type' => 'textarea', 'label' => 'خلاصه', 'rows' => 2 ),
						'cover'        => array( 'type' => 'image', 'label' => 'کاور (اختیاری)' ),
						'video_url'    => array( 'type' => 'video', 'label' => 'بارگذاری فایل ویدئو بازپخش (mp4)' ),
						'embed_url'    => array( 'type' => 'url', 'label' => 'یا لینک iframe بازپخش (یوتیوب/آپارات/…)' ),
					),
				),
			),
		),

		'testimonials' => array(
			'title'  => 'رضایت مشتریان',
			'icon'   => 'quote',
			'desc'   => 'کارت‌های ویدئویی رضایت',
			'fields' => array(
				'eyebrow' => array( 'type' => 'text', 'label' => 'ابرچسب' ),
				'title'   => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'     => array( 'type' => 'textarea', 'label' => 'توضیح سکشن', 'rows' => 2 ),
				'items'   => array(
					'type'   => 'repeater',
					'label'  => 'کارت‌های رضایت',
					'fields' => array(
						'name'        => array( 'type' => 'text', 'label' => 'نام و فامیل' ),
						'role'        => array( 'type' => 'text', 'label' => 'نقش/توضیح کوچک' ),
						'avatar'      => array( 'type' => 'image', 'label' => 'آواتار (تصویر شخص)' ),
						'cover'       => array( 'type' => 'image', 'label' => 'کاور ویدئو (ریل ۹:۱۶)' ),
						'amount'      => array( 'type' => 'text', 'label' => 'میزان سود (مثلاً +$540)' ),
						'pct'         => array( 'type' => 'text', 'label' => 'درصد سود' ),
						'duration'    => array( 'type' => 'text', 'label' => 'مدت ویدئو' ),
						'cooperation' => array( 'type' => 'text', 'label' => 'مدت همکاری (بج بالای کارت)' ),
						'quote'       => array( 'type' => 'textarea', 'label' => 'نقل‌قول/تجربه', 'rows' => 3 ),
						'video_url'   => array( 'type' => 'video', 'label' => 'بارگذاری فایل ویدئو (mp4) از کتابخانه' ),
						'embed_url'   => array( 'type' => 'url', 'label' => 'یا لینک iframe پخش (یوتیوب/آپارات/…)' ),
					),
				),
			),
		),

		'contact' => array(
			'title'  => 'ارتباط با ما',
			'icon'   => 'mail',
			'desc'   => 'کانال‌های رسمی، تذکر امنیتی و فرم پیام',
			'fields' => array(
				'eyebrow'       => array( 'type' => 'text', 'label' => 'ابرچسب' ),
				'title'         => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'           => array( 'type' => 'textarea', 'label' => 'توضیح سکشن', 'rows' => 2 ),
				'channels'       => array(
					'type'   => 'repeater',
					'label'  => 'کارت‌های کانال ارتباطی',
					'desc'    => 'افزودن، حذف و ویرایش آزاد — با لینک اختیاری',
					'fields' => array(
						'icon'   => array(
							'type'    => 'select',
							'label'   => 'آیکون',
							'options' => array( 'telegram' => 'تلگرام', 'instagram' => 'اینستاگرام', 'mail' => 'ایمیل', 'link' => 'لینک/سایت' ),
						),
						'title'  => array( 'type' => 'text', 'label' => 'عنوان کارت' ),
						'handle' => array( 'type' => 'text', 'label' => 'متن زیر عنوان (نمایشی)' ),
						'url'    => array( 'type' => 'text', 'label' => 'لینک (خالی = لینک پیش‌فرض از تنظیمات عمومی)' ),
					),
				),
				'sec_title'     => array( 'type' => 'text', 'label' => 'عنوان تذکر امنیتی' ),
				'sec_text'      => array( 'type' => 'textarea_html', 'label' => 'متن تذکر امنیتی', 'rows' => 3 ),
				'form_title'    => array( 'type' => 'text', 'label' => 'عنوان فرم' ),
				'form_sub'      => array( 'type' => 'textarea', 'label' => 'توضیح فرم', 'rows' => 2 ),
				'form_btn'      => array( 'type' => 'text', 'label' => 'متن دکمه ارسال' ),
			),
		),

		'faq' => array(
			'title'  => 'سوالات متداول',
			'icon'   => 'help',
			'desc'   => 'آکاردئون پرسش و پاسخ',
			'fields' => array(
				'eyebrow' => array( 'type' => 'text', 'label' => 'ابرچسب' ),
				'title'   => array( 'type' => 'text', 'label' => 'عنوان سکشن' ),
				'sub'     => array( 'type' => 'textarea', 'label' => 'توضیح سکشن', 'rows' => 2 ),
				'items'   => array(
					'type'   => 'repeater',
					'label'  => 'پرسش و پاسخ‌ها',
					'fields' => array(
						'q' => array( 'type' => 'text', 'label' => 'سؤال' ),
						'a' => array( 'type' => 'textarea_html', 'label' => 'پاسخ', 'rows' => 4 ),
					),
				),
			),
		),

		'sms' => array(
			'title'  => 'پیامک (SMS)',
			'icon'   => 'sms',
			'desc'   => 'ارسال خودکار با وب‌سرویس مانوچ (Manooch)',
			'fields' => array(
				'api_base'            => array( 'type' => 'url', 'label' => 'آدرس وب‌سرویس (Base URL)', 'desc' => 'پیش‌فرض: https://sms.manooch.site' ),
				'api_token'           => array( 'type' => 'password', 'label' => 'توکن دسترسی (Bearer Token)' ),
				'line'                => array( 'type' => 'text', 'label' => 'شماره خط (Line)' ),
				'sign_key'            => array( 'type' => 'password', 'label' => 'کلید امضای Callback (HMAC SHA-256)' ),
				'admin_phone'         => array( 'type' => 'text', 'label' => 'شماره موبایل مدیر (دریافت اعلان‌ها)' ),
				'auto_enabled'        => array( 'type' => 'checkbox', 'label' => 'فعال‌سازی ارسال پیامک خودکار' ),
				'auto_prereg_on'      => array( 'type' => 'checkbox', 'label' => 'پیش‌ثبت‌نام → پیامک به کاربر' ),
				'auto_prereg_text'    => array( 'type' => 'textarea', 'label' => 'متن پیامک پیش‌ثبت‌نام (به کاربر)', 'rows' => 3, 'desc' => 'متغیرها: {name} {phone} {ref} {site}' ),
				'auto_prereg_admin_on'=> array( 'type' => 'checkbox', 'label' => 'پیش‌ثبت‌نام → اعلان به مدیر' ),
				'auto_prereg_admin_text' => array( 'type' => 'textarea', 'label' => 'متن اعلان پیش‌ثبت‌نام (به مدیر)', 'rows' => 3, 'desc' => 'متغیرها: {name} {phone} {ref}' ),
				'auto_contact_on'     => array( 'type' => 'checkbox', 'label' => 'فرم تماس → اعلان پیامکی به مدیر' ),
				'auto_contact_text'   => array( 'type' => 'textarea', 'label' => 'متن اعلان فرم تماس (به مدیر)', 'rows' => 4, 'desc' => 'متغیرها: {name} {contact} {phone} {topic} {message} {site}' ),
				'auto_reply_on'       => array( 'type' => 'checkbox', 'label' => 'فرم تماس → پاسخ خودکار به کاربر (با شماره)' ),
				'auto_reply_text'     => array( 'type' => 'textarea', 'label' => 'متن پاسخ خودکار', 'rows' => 3, 'desc' => 'متغیرها: {name} {topic} {site}' ),
				'inbox'               => array( 'type' => 'inbox', 'label' => 'پیامک‌های دریافتی و وضعیت ارسال' ),
			),
		),

		'prereg' => array(
			'title'  => 'پیش‌ثبت‌نام‌ها',
			'icon'   => 'prereg',
			'desc'   => 'لیست ثبت‌نام‌های فرم پیش‌ثبت‌نام سایت',
			'fields' => array(
				'prereg_list' => array( 'type' => 'prereg_list', 'label' => 'پیش‌ثبت‌نام‌ها' ),
			),
		),

		'footer' => array(
			'title'  => 'فوتر (پاورقی)',
			'icon'   => 'layout',
			'desc'   => 'متن برند، لینک‌ها و هشدار ریسک',
			'fields' => array(
				'brand_tagline' => array( 'type' => 'text', 'label' => 'تگ‌لاین برند (زیر لوگو در نوار بالا)' ),
				'brand_text'    => array( 'type' => 'textarea_html', 'label' => 'معرفی برند در فوتر', 'rows' => 3 ),
				'quick_title'   => array( 'type' => 'text', 'label' => 'عنوان ستون دسترسی سریع' ),
				'links'         => array(
					'type'   => 'repeater',
					'label'  => 'لینک‌های دسترسی سریع',
					'fields' => array(
						'label' => array( 'type' => 'text', 'label' => 'متن' ),
						'url'   => array( 'type' => 'text', 'label' => 'لینک' ),
					),
				),
				'contact_title' => array( 'type' => 'text', 'label' => 'عنوان ستون ارتباط' ),
				'contact_links' => array(
					'type'   => 'repeater',
					'label'  => 'لینک‌های ستون ارتباط',
					'fields' => array(
						'label' => array( 'type' => 'text', 'label' => 'متن' ),
						'url'   => array( 'type' => 'text', 'label' => 'لینک' ),
					),
				),
				'risk'          => array( 'type' => 'textarea_html', 'label' => 'متن هشدار ریسک', 'rows' => 4 ),
				'copy_year'     => array( 'type' => 'text', 'label' => 'سال کپی‌رایت' ),
				'copyright'     => array( 'type' => 'text', 'label' => 'متن کپی‌رایت' ),
				'seo_heading'   => array( 'type' => 'text', 'label' => 'عنوان (H2) متن سئو' ),
				'seo_text'      => array( 'type' => 'textarea_html', 'label' => 'متن بلند سئو (بالای فوتر) — هر پاراگراف در <p>…</p>', 'rows' => 14, 'desc' => 'در صفحه اصلی فقط ۳ خط اول دیده می‌شود؛ با «مشاهده بیشتر» باز و با «بستن» بسته می‌شود' ),
				'seo_more_label'=> array( 'type' => 'text', 'label' => 'متن دکمه «مشاهده بیشتر»' ),
				'seo_less_label'=> array( 'type' => 'text', 'label' => 'متن دکمه «بستن»' ),
			),
		),

	);
}

/**
 * Sub-tab groups per section tab — keeps each panel short (no long scroll).
 * Each group: key, title, fields (keys of that tab's fields array).
 */
function mf_admin_groups() {
	return array(

		'general' => array(
			array( 'key' => 'identity', 'title' => 'هویت و ظاهر', 'fields' => array( 'meta_title', 'meta_desc', 'logo', 'favicon_ico', 'favicon_png', 'apple_icon', 'theme_color' ) ),
			array( 'key' => 'copy', 'title' => 'کپی‌ترید', 'fields' => array( 'copy_trade_url', 'copy_user_pct', 'copy_fee_pct', 'copy_risk', 'copy_dd' ) ),
			array( 'key' => 'broker', 'title' => 'بروکر همکار', 'fields' => array( 'broker_name', 'broker_subtitle', 'broker_initial', 'broker_logo', 'broker_signup_url', 'broker_account_type', 'broker_min_deposit' ) ),
			array( 'key' => 'channels', 'title' => 'لایو و کانال‌ها', 'fields' => array( 'live_schedule', 'telegram_handle', 'telegram_url', 'instagram_handle', 'instagram_url', 'email' ) ),
			array( 'key' => 'api', 'title' => 'اتصال / API', 'fields' => array( 'form_endpoint', 'prereg_endpoint' ) ),
		),

		'nav' => array(
			array( 'key' => 'buttons', 'title' => 'دکمه‌ها', 'fields' => array( 'nav_prereg', 'nav_cta', 'nav_prereg_drawer', 'nav_cta_drawer' ) ),
			array( 'key' => 'links', 'title' => 'لینک‌ها', 'fields' => array( 'nav_links', 'drawer_links' ) ),
		),

		'hero' => array(
			array( 'key' => 'heading', 'title' => 'تیتر و توضیح', 'fields' => array( 'kicker', 'kicker_strong', 'h1', 'h1_accent', 'title_main', 'title_accent', 'en_tag', 'desc' ) ),
			array( 'key' => 'cta', 'title' => 'دکمه‌ها و اعتماد', 'fields' => array( 'cta1_label', 'cta2_label', 'prereg_label', 'trust' ) ),
			array( 'key' => 'terminal', 'title' => 'ترمینال و آمار', 'fields' => array( 'term_title', 'term_sub', 'term_live', 'stats', 'foot_note' ) ),
			array( 'key' => 'notifs', 'title' => 'اعلان‌ها', 'fields' => array( 'notif_title', 'notif_tag', 'notifications' ) ),
		),

		'broker' => array(
			array( 'key' => 'intro', 'title' => 'متن سکشن', 'fields' => array( 'eyebrow', 'title', 'sub' ) ),
			array( 'key' => 'card', 'title' => 'کارت و مشخصات', 'fields' => array( 'brand_title', 'brand_desc', 'specs' ) ),
			array( 'key' => 'features', 'title' => 'مزایا', 'fields' => array( 'feat_title', 'features' ) ),
			array( 'key' => 'actions', 'title' => 'دکمه‌ها و مراحل', 'fields' => array( 'cta_label', 'cta_video_label', 'cta_hint', 'steps' ) ),
		),

		'tutorials' => array(
			array( 'key' => 'intro', 'title' => 'متن سکشن', 'fields' => array( 'eyebrow', 'title', 'sub' ) ),
			array( 'key' => 'videos', 'title' => 'ویدئوها', 'fields' => array( 'videos' ) ),
		),

		'control' => array(
			array( 'key' => 'intro', 'title' => 'متن سکشن', 'fields' => array( 'eyebrow', 'title', 'sub' ) ),
			array( 'key' => 'principles', 'title' => 'اصول کنترل', 'fields' => array( 'panel_title', 'principles' ) ),
			array( 'key' => 'disclaimer', 'title' => 'سلب مسئولیت', 'fields' => array( 'disc_title', 'disc_sub', 'disc_points', 'disc_footer' ) ),
			array( 'key' => 'sim', 'title' => 'پیش‌نمایش توقف', 'fields' => array( 'sim_title', 'sim_desc', 'sim_btn' ) ),
		),

		'live' => array(
			array( 'key' => 'stream', 'title' => 'لینک و پخش زنده', 'fields' => array( 'live_url', 'stream_url', 'stream_title' ) ),
			array( 'key' => 'intro', 'title' => 'متن و محورها', 'fields' => array( 'title', 'sub', 'agenda' ) ),
			array( 'key' => 'banner', 'title' => 'بنر نشست بعدی', 'fields' => array( 'rsvp_label', 'live_link_label', 'banner', 'next_tag', 'next_gold', 'next_title', 'next_hint' ) ),
			array( 'key' => 'timer', 'title' => 'شمارش معکوس', 'fields' => array( 'countdown_label', 'timer_note', 'chips' ) ),
			array( 'key' => 'archive', 'title' => 'آرشیو نشست‌ها', 'fields' => array( 'archive_title', 'archive_tag', 'trades' ) ),
		),

		'testimonials' => array(
			array( 'key' => 'intro', 'title' => 'متن سکشن', 'fields' => array( 'eyebrow', 'title', 'sub' ) ),
			array( 'key' => 'items', 'title' => 'کارت‌های رضایت', 'fields' => array( 'items' ) ),
		),

		'contact' => array(
			array( 'key' => 'intro', 'title' => 'متن سکشن', 'fields' => array( 'eyebrow', 'title', 'sub' ) ),
			array( 'key' => 'channels', 'title' => 'کانال‌ها و امنیت', 'fields' => array( 'channels', 'sec_title', 'sec_text' ) ),
			array( 'key' => 'form', 'title' => 'فرم پیام', 'fields' => array( 'form_title', 'form_sub', 'form_btn' ) ),
		),

		'faq' => array(
			array( 'key' => 'intro', 'title' => 'متن سکشن', 'fields' => array( 'eyebrow', 'title', 'sub' ) ),
			array( 'key' => 'items', 'title' => 'پرسش و پاسخ‌ها', 'fields' => array( 'items' ) ),
		),

		'footer' => array(
			array( 'key' => 'brand', 'title' => 'برند و هشدار ریسک', 'fields' => array( 'brand_tagline', 'brand_text', 'risk' ) ),
			array( 'key' => 'links', 'title' => 'لینک‌ها', 'fields' => array( 'quick_title', 'links', 'contact_title', 'contact_links' ) ),
			array( 'key' => 'seo', 'title' => 'متن سئو (بالای فوتر)', 'fields' => array( 'seo_heading', 'seo_text', 'seo_more_label', 'seo_less_label' ) ),
			array( 'key' => 'copyright', 'title' => 'کپی‌رایت', 'fields' => array( 'copy_year', 'copyright' ) ),
		),

		'sms' => array(
			array( 'key' => 'conn', 'title' => 'اتصال وب‌سرویس', 'fields' => array( 'api_base', 'api_token', 'line', 'sign_key', 'admin_phone' ) ),
			array( 'key' => 'auto', 'title' => 'پیامک‌های خودکار', 'fields' => array( 'auto_enabled', 'auto_prereg_on', 'auto_prereg_text', 'auto_prereg_admin_on', 'auto_prereg_admin_text', 'auto_contact_on', 'auto_contact_text', 'auto_reply_on', 'auto_reply_text' ) ),
			array( 'key' => 'state', 'title' => 'دریافتی و وضعیت', 'fields' => array( 'inbox' ) ),
		),

		'prereg' => array(
			array( 'key' => 'list', 'title' => 'پیش‌ثبت‌نام‌ها', 'fields' => array( 'prereg_list' ) ),
		),

	);
}

/**
 * Normalized groups for a tab: adds a fallback group for unassigned fields,
 * returns an empty array when the tab has fewer than two groups (no sub-tabs).
 */
function mf_admin_tab_groups( $tab_key, $tab ) {
	$map = mf_admin_groups();
	if ( empty( $map[ $tab_key ] ) || empty( $tab['fields'] ) ) {
		return array();
	}
	$groups   = $map[ $tab_key ];
	$assigned = array();
	foreach ( $groups as $g ) {
		foreach ( isset( $g['fields'] ) ? $g['fields'] : array() as $fk ) {
			$assigned[ $fk ] = true;
		}
	}
	$left = array_values( array_diff( array_keys( $tab['fields'] ), array_keys( $assigned ) ) );
	if ( $left ) {
		$groups[] = array( 'key' => 'misc', 'title' => 'سایر', 'fields' => $left );
	}
	return count( $groups ) > 1 ? $groups : array();
}

class Mirrorfa_Admin {

	const OPTION = 'mirrorfa_options';
	const SLUG   = 'mirrorfa-panel';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'maybe_save' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function menu() {
		add_menu_page(
			'MIRRORFA — پنل محتوا',
			'MIRRORFA',
			'manage_options',
			self::SLUG,
			array( $this, 'render' ),
			'dashicons-format-image',
			3
		);
		remove_submenu_page( self::SLUG, self::SLUG );
		add_submenu_page(
			self::SLUG,
			'مدیریت محتوا',
			'مدیریت محتوا',
			'manage_options',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	public function assets( $hook ) {
		// Hook names differ between the top-level and submenu registrations
		// across WP versions — key off the page param (and the hook as a
		// fallback) so admin.css/admin.js ALWAYS load on the panel.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( self::SLUG !== $page && false === strpos( (string) $hook, self::SLUG ) ) {
			return;
		}
		wp_enqueue_style( 'mirrorfa-fonts', mf_fonts_url(), array(), null );
		wp_enqueue_style( 'mirrorfa-admin', mf_asset( 'assets/css/admin.css' ), array( 'mirrorfa-fonts' ), MF_VER );
		wp_enqueue_media();
		wp_enqueue_script( 'mirrorfa-admin', mf_asset( 'assets/js/admin.js' ), array( 'jquery' ), MF_VER, true );
		wp_localize_script(
			'mirrorfa-admin',
			'MirrorfaAdmin',
			array(
				'addRow'  => 'افزودن ردیف',
				'delRow'  => 'حذف',
				'restUrl' => esc_url_raw( rest_url( 'mirrorfa/v1/' ) ),
				'nonce'   => wp_create_nonce( 'wp_rest' ),
				'up'      => 'بالا',
				'down'    => 'پایین',
				'media'   => 'انتخاب تصویر',
				'none'    => '— بدون تصویر —',
			)
		);
	}

	public function maybe_save() {
		if ( ! isset( $_POST['mirrorfa_save'] ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		check_admin_referer( 'mirrorfa_save_nonce', 'mirrorfa_nonce' );

		$raw    = isset( $_POST['mirrorfa'] ) && is_array( $_POST['mirrorfa'] ) ? wp_unslash( $_POST['mirrorfa'] ) : array();
		$schema = mf_admin_schema();

		// Only the active tab is submitted — merge it over previously saved tabs.
		$saved = get_option( self::OPTION, array() );
		$clean = is_array( $saved ) ? $saved : array();
		foreach ( $schema as $tab_key => $tab ) {
			if ( ! isset( $raw[ $tab_key ] ) || ! is_array( $raw[ $tab_key ] ) ) {
				continue;
			}
			$clean[ $tab_key ] = mf_sanitize_tree( $raw[ $tab_key ], $tab['fields'] );
		}
		update_option( self::OPTION, $clean );

		add_settings_error(
			'mirrorfa_messages',
			'mirrorfa_saved',
			'تغییرات با موفقیت ذخیره شد ✓',
			'success'
		);
		set_transient( 'settings_errors', get_settings_errors(), 30 );
		wp_safe_redirect( add_query_arg( array( 'page' => self::SLUG, 'updated' => '1' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$schema = mf_admin_schema();
		$saved  = get_option( self::OPTION, array() );
		$active = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : key( $schema );
		if ( ! isset( $schema[ $active ] ) ) {
			$active = key( $schema );
		}
		?>
		<div class="mf-admin" dir="rtl">
			<div class="mf-topbar">
				<div class="mf-brand">
					<span class="mf-diamond"></span>
					<div>
						<strong>MIRRORFA</strong>
						<span>پنل مدیریت محتوای سایت</span>
					</div>
				</div>
				<div class="mf-topbar-actions">
					<a class="mf-btn mf-btn-ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">مشاهده سایت ↗</a>
				</div>
			</div>

			<?php if ( isset( $_GET['updated'] ) ) : ?>
				<div class="mf-toast">تغییرات ذخیره شد ✓</div>
			<?php endif; ?>

			<form method="post" id="mf-form">
				<?php wp_nonce_field( 'mirrorfa_save_nonce', 'mirrorfa_nonce' ); ?>
				<div class="mf-layout">
					<aside class="mf-tabs">
						<?php foreach ( $schema as $key => $tab ) : ?>
							<a class="mf-tab <?php echo $key === $active ? 'is-active' : ''; ?>"
							   href="<?php echo esc_url( add_query_arg( array( 'page' => self::SLUG, 'tab' => $key ), admin_url( 'admin.php' ) ) ); ?>">
								<span class="mf-tab-icon mf-icon-<?php echo esc_attr( $tab['icon'] ); ?>" aria-hidden="true"></span>
								<span class="mf-tab-label"><?php echo esc_html( $tab['title'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</aside>

					<main class="mf-content">
						<?php $tab = $schema[ $active ]; ?>
						<header class="mf-tab-head">
							<h1><?php echo esc_html( $tab['title'] ); ?></h1>
							<p><?php echo esc_html( $tab['desc'] ); ?></p>
						</header>

						<?php $mf_groups = mf_admin_tab_groups( $active, $tab ); ?>
						<?php if ( $mf_groups ) : ?>
							<div class="mf-subtabs" role="tablist" aria-label="بخش‌های این سکشن">
								<?php foreach ( $mf_groups as $mf_gi => $mf_g ) : ?>
									<button type="button" class="mf-subtab<?php echo 0 === $mf_gi ? ' is-active' : ''; ?>"
									        data-sub="<?php echo esc_attr( $mf_g['key'] ); ?>"
									        aria-selected="<?php echo 0 === $mf_gi ? 'true' : 'false'; ?>">
										<?php echo esc_html( $mf_g['title'] ); ?>
									</button>
								<?php endforeach; ?>
							</div>
							<?php foreach ( $mf_groups as $mf_gi => $mf_g ) : ?>
								<div class="mf-subpanel" data-subpanel="<?php echo esc_attr( $mf_g['key'] ); ?>"<?php echo 0 === $mf_gi ? '' : ' style="display:none"'; ?>>
									<div class="mf-card">
										<?php foreach ( $mf_g['fields'] as $mf_fk ) : ?>
											<?php if ( isset( $tab['fields'][ $mf_fk ] ) ) : ?>
												<?php $this->field( $mf_fk, $tab['fields'][ $mf_fk ], $saved, $active ); ?>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						<?php else : ?>
							<div class="mf-card">
								<?php foreach ( $tab['fields'] as $key => $field ) : ?>
									<?php $this->field( $key, $field, $saved, $active ); ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<div class="mf-savebar">
							<button type="submit" name="mirrorfa_save" value="1" class="mf-btn mf-btn-primary">ذخیره تغییرات</button>
							<span class="mf-save-hint">همه تب‌ها در یک فرم ذخیره می‌شوند</span>
						</div>
					</main>
				</div>
			</form>
		</div>
		<?php
	}

	private function val( $key, $saved, $section ) {
		if ( isset( $saved[ $section ] ) && array_key_exists( $key, $saved[ $section ] ) ) {
			return $saved[ $section ][ $key ];
		}
		$d = mf_defaults();
		return isset( $d[ $section ][ $key ] ) ? $d[ $section ][ $key ] : '';
	}

	private function field( $key, $field, $saved, $section, $prefix = '' ) {
		$name  = 'mirrorfa[' . $section . '][' . $prefix . $key . ']';
		$type  = isset( $field['type'] ) ? $field['type'] : 'text';
		$value = $this->val( $key, $saved, $section );
		$id    = 'mf-' . sanitize_html_class( str_replace( array( '[', ']', '.' ), '-', $prefix . $key ) );
		?>
		<div class="mf-field mf-field-<?php echo esc_attr( $type ); ?>" data-field="<?php echo esc_attr( $key ); ?>">
			<label class="mf-label" for="<?php echo esc_attr( $id ); ?>">
				<?php echo esc_html( isset( $field['label'] ) ? $field['label'] : $key ); ?>
				<?php if ( ! empty( $field['desc'] ) ) : ?>
					<span class="mf-desc"><?php echo esc_html( $field['desc'] ); ?></span>
				<?php endif; ?>
			</label>
			<div class="mf-control">
			<?php
			switch ( $type ) {
				case 'textarea':
				case 'textarea_html':
					printf(
						'<textarea id="%1$s" name="%2$s" rows="%3$d" class="mf-input mf-textarea"%4$s>%5$s</textarea>',
						esc_attr( $id ),
						esc_attr( $name ),
						intval( isset( $field['rows'] ) ? $field['rows'] : 3 ),
						'textarea_html' === $type ? ' data-html="1"' : '',
						esc_textarea( is_scalar( $value ) ? $value : '' )
					);
					break;

				case 'url':
				case 'email':
				case 'number':
				case 'color':
					printf(
						'<input id="%1$s" name="%2$s" type="%3$s" class="mf-input" value="%4$s">',
						esc_attr( $id ),
						esc_attr( $name ),
						esc_attr( $type === 'url' ? 'text' : $type ),
						esc_attr( is_scalar( $value ) ? $value : '' )
					);
					break;

				case 'checkbox':
					printf(
						'<label class="mf-switch"><input id="%1$s" name="%2$s" type="checkbox" value="1" %3$s><span></span></label>',
						esc_attr( $id ),
						esc_attr( $name ),
						checked( $value, '1', false )
					);
					break;

				case 'select':
					printf( '<select id="%1$s" name="%2$s" class="mf-input">', esc_attr( $id ), esc_attr( $name ) );
					foreach ( ( isset( $field['options'] ) ? $field['options'] : array() ) as $ov => $ol ) {
						printf(
							'<option value="%s" %s>%s</option>',
							esc_attr( $ov ),
							selected( $value, $ov, false ),
							esc_html( $ol )
						);
					}
					echo '</select>';
					break;

				case 'image':
					$src = is_scalar( $value ) && $value ? $value : '';
					?>
					<div class="mf-media" data-input="<?php echo esc_attr( $name ); ?>">
						<img class="mf-media-preview" src="<?php echo esc_url( $src ); ?>" alt="" <?php echo $src ? '' : 'style="display:none"'; ?>>
						<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $src ); ?>">
						<div class="mf-media-actions">
							<button type="button" class="mf-btn mf-btn-small mf-media-pick">انتخاب تصویر</button>
							<button type="button" class="mf-btn mf-btn-small mf-btn-ghost mf-media-clear">حذف</button>
						</div>
					</div>
					<?php
					break;

				case 'video':
					$src = is_scalar( $value ) && $value ? $value : '';
					?>
					<div class="mf-media" data-input="<?php echo esc_attr( $name ); ?>" data-lib="video" data-title="انتخاب ویدئو">
						<video class="mf-media-preview" src="<?php echo esc_url( $src ); ?>" controls muted preload="metadata" <?php echo $src ? '' : 'style="display:none"'; ?>></video>
						<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $src ); ?>">
						<div class="mf-media-actions">
							<button type="button" class="mf-btn mf-btn-small mf-media-pick">بارگذاری ویدئو</button>
							<button type="button" class="mf-btn mf-btn-small mf-btn-ghost mf-media-clear">حذف</button>
						</div>
					</div>
					<?php
					break;

				case 'password':
					printf(
						'<input id="%1$s" name="%2$s" type="password" class="mf-input" value="%3$s" autocomplete="new-password">',
						esc_attr( $id ),
						esc_attr( $name ),
						esc_attr( is_scalar( $value ) ? $value : '' )
					);
					break;

				case 'inbox':
					$mf_last  = get_option( 'mirrorfa_sms_last', array() );
					$mf_inbox = get_option( 'mirrorfa_sms_inbox', array() );
					$mf_inbox = is_array( $mf_inbox ) ? $mf_inbox : array();
					?>
					<div class="mf-inbox">
						<div class="mf-inbox-row"><b>آدرس بازگشت (Callback) در پنل مانوچ:</b> <span class="mono" dir="ltr"><?php echo esc_html( mf_sms_callback_url() ); ?></span></div>
						<div class="mf-inbox-row"><b>آخرین ارسال:</b> <?php echo esc_html( is_array( $mf_last ) && $mf_last ? ( ( isset( $mf_last['status'] ) && 'ok' === $mf_last['status'] ) ? 'موفق ✓' : 'خطا ✗' ) . ' — ' . ( isset( $mf_last['msg'] ) ? $mf_last['msg'] : '' ) . ' · ' . ( isset( $mf_last['time'] ) ? $mf_last['time'] : '' ) : '—' ); ?></div>
						<div class="mf-inbox-row"><button type="button" class="mf-btn mf-btn-small" id="mf-sms-test">ارسال پیامک تست به شماره اعلان</button></div>
						<div class="mf-inbox-list">
							<?php if ( ! $mf_inbox ) : ?>
								<div class="mf-inbox-empty">هنوز پیامک دریافتی ثبت نشده است. پس از تنظیم کلید امضا، پیام‌های ورودی از مسیر بازگشت بالا اینجا نمایش داده می‌شوند.</div>
							<?php else : ?>
								<?php foreach ( $mf_inbox as $mf_msg ) : ?>
									<div class="mf-inbox-item">
										<span class="t"><?php echo esc_html( isset( $mf_msg['time'] ) ? $mf_msg['time'] : '' ); ?></span>
										· <b><?php echo esc_html( isset( $mf_msg['from'] ) ? $mf_msg['from'] : '' ); ?></b>
										<div><?php echo esc_html( isset( $mf_msg['text'] ) ? $mf_msg['text'] : '' ); ?></div>
									</div>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>
					<?php
					break;

				case 'prereg_list':
					global $wpdb;
					$mf_pf     = $wpdb->prefix . 'mirrorfa_prereg';
					$mf_labels = array( 'new' => 'جدید', 'contacted' => 'تماس گرفته شد', 'done' => 'انجام شد', 'rejected' => 'رد شده' );
					$mf_stat   = array_fill_keys( array_keys( $mf_labels ), 0 );
					$mf_g      = $wpdb->get_results( "SELECT status, COUNT(*) c FROM {$mf_pf} GROUP BY status", OBJECT_K );
					foreach ( (array) $mf_g as $mf_sk => $mf_so ) {
						if ( isset( $mf_stat[ $mf_sk ] ) ) {
							$mf_stat[ $mf_sk ] = (int) $mf_so->c;
						}
					}
					$mf_total  = array_sum( $mf_stat );
					$mf_rows   = $wpdb->get_results( "SELECT * FROM {$mf_pf} ORDER BY id DESC LIMIT 300" );
					$mf_export = esc_url( rest_url( 'mirrorfa/v1/prereg/export' ) . '?_wpnonce=' . wp_create_nonce( 'wp_rest' ) );
					?>
					<div class="mf-inbox">
						<div class="mf-inbox-row"><b>کل: <?php echo (int) $mf_total; ?></b> · جدید: <?php echo (int) $mf_stat['new']; ?> · تماس گرفته: <?php echo (int) $mf_stat['contacted']; ?> · انجام شده: <?php echo (int) $mf_stat['done']; ?> · رد شده: <?php echo (int) $mf_stat['rejected']; ?> · نمایش ۳۰۰ ردیف آخر · <a href="<?php echo $mf_export; ?>">خروجی CSV (اکسل)</a></div>
						<?php if ( empty( $mf_rows ) ) : ?>
							<div class="mf-inbox-empty">هنوز پیش‌ثبت‌نامی ثبت نشده است. پس از ثبت فرم پیش‌ثبت‌نام در سایت، اینجا نمایش داده می‌شود.</div>
						<?php else : ?>
							<div class="mf-inbox-list">
								<?php foreach ( $mf_rows as $mf_r ) : ?>
									<div class="mf-prereg-item" data-id="<?php echo (int) $mf_r->id; ?>">
										<div class="t">#<?php echo (int) $mf_r->id; ?> · <?php echo esc_html( $mf_r->created_at ); ?> · کد: <b><?php echo esc_html( $mf_r->ref ); ?></b><?php echo $mf_r->sms ? ' · پیامک خوش‌آمد ارسال شد' : ''; ?></div>
										<div><b><?php echo esc_html( $mf_r->name ); ?></b> — <span dir="ltr"><?php echo esc_html( $mf_r->phone ); ?></span><?php echo $mf_r->handle ? ' · آیدی: ' . esc_html( $mf_r->handle ) : ''; ?><?php echo $mf_r->budget ? ' · بودجه: ' . esc_html( $mf_r->budget ) : ''; ?><?php echo $mf_r->exp ? ' · سوابق: ' . esc_html( $mf_r->exp ) : ''; ?></div>
										<?php if ( $mf_r->note ) : ?>
											<div class="note">یادداشت: <?php echo esc_html( $mf_r->note ); ?></div>
										<?php endif; ?>
										<div class="st"><select class="mf-prereg-status" aria-label="وضعیت">
											<?php foreach ( $mf_labels as $mf_v => $mf_l ) : ?>
												<option value="<?php echo esc_attr( $mf_v ); ?>"<?php selected( $mf_r->status, $mf_v ); ?>><?php echo esc_html( $mf_l ); ?></option>
											<?php endforeach; ?>
										</select></div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
					<?php
					break;

				case 'order':
					$allowed = isset( $field['allowed'] ) ? array_values( $field['allowed'] ) : array();
					$labels  = isset( $field['labels'] ) ? $field['labels'] : array();
					$current = is_array( $value ) ? array_values( array_intersect( array_map( 'strval', $value ), $allowed ) ) : array();
					$current = array_merge( $current, array_values( array_diff( $allowed, $current ) ) );
					?>
					<div class="mf-repeater mf-order">
						<div class="mf-rows">
							<?php foreach ( $current as $slug ) : ?>
								<div class="mf-row">
									<div class="mf-row-head">
										<span class="mf-order-label"><?php echo esc_html( isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug ); ?><span class="mf-order-hint">برای جابه‌جایی ▲▼ بزنید</span></span>
										<span class="mf-row-tools">
											<button type="button" class="mf-row-btn mf-row-up" title="بالا">▲</button>
											<button type="button" class="mf-row-btn mf-row-down" title="پایین">▼</button>
										</span>
									</div>
									<input type="hidden" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( $slug ); ?>">
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<?php
					break;

				case 'repeater':
					$rows  = is_array( $value ) ? array_values( $value ) : array();
					$sub   = isset( $field['fields'] ) ? $field['fields'] : array();
					?>
					<div class="mf-repeater" data-name="<?php echo esc_attr( $name ); ?>">
						<div class="mf-rows">
							<?php foreach ( $rows as $i => $row ) : ?>
								<div class="mf-row">
									<div class="mf-row-head">
										<span class="mf-row-num">#<?php echo intval( $i + 1 ); ?></span>
										<span class="mf-row-tools">
											<button type="button" class="mf-row-btn mf-row-up" title="بالا">▲</button>
											<button type="button" class="mf-row-btn mf-row-down" title="پایین">▼</button>
											<button type="button" class="mf-row-btn mf-row-del" title="حذف">✕</button>
										</span>
									</div>
									<div class="mf-row-fields">
										<?php foreach ( $sub as $sk => $sf ) : ?>
											<?php
											$sub_id    = $id . '-' . $i . '-' . $sk;
											$sub_name  = $name . '[' . $i . '][' . $sk . ']';
											$sub_val   = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
											$sub_type  = isset( $sf['type'] ) ? $sf['type'] : 'text';
											$sub_label = isset( $sf['label'] ) ? $sf['label'] : $sk;
											?>
											<div class="mf-sub mf-sub-<?php echo esc_attr( $sub_type ); ?>">
												<label class="mf-sub-label" for="<?php echo esc_attr( $sub_id ); ?>"><?php echo esc_html( $sub_label ); ?></label>
												<?php if ( in_array( $sub_type, array( 'textarea', 'textarea_html' ), true ) ) : ?>
													<textarea id="<?php echo esc_attr( $sub_id ); ?>" name="<?php echo esc_attr( $sub_name ); ?>" rows="<?php echo intval( isset( $sf['rows'] ) ? $sf['rows'] : 2 ); ?>" class="mf-input mf-textarea"><?php echo esc_textarea( is_scalar( $sub_val ) ? $sub_val : '' ); ?></textarea>
											<?php elseif ( 'image' === $sub_type ) : ?>
												<div class="mf-media" data-input="<?php echo esc_attr( $sub_name ); ?>">
													<img class="mf-media-preview" src="<?php echo esc_url( is_scalar( $sub_val ) ? $sub_val : '' ); ?>" alt="" <?php echo $sub_val ? '' : 'style="display:none"'; ?>>
													<input type="hidden" name="<?php echo esc_attr( $sub_name ); ?>" value="<?php echo esc_attr( is_scalar( $sub_val ) ? $sub_val : '' ); ?>">
													<div class="mf-media-actions">
														<button type="button" class="mf-btn mf-btn-small mf-media-pick">تصویر</button>
														<button type="button" class="mf-btn mf-btn-small mf-btn-ghost mf-media-clear">حذف</button>
													</div>
												</div>
											<?php elseif ( 'video' === $sub_type ) : ?>
												<div class="mf-media" data-input="<?php echo esc_attr( $sub_name ); ?>" data-lib="video" data-title="انتخاب ویدئو">
													<video class="mf-media-preview" src="<?php echo esc_url( is_scalar( $sub_val ) ? $sub_val : '' ); ?>" controls muted preload="metadata" <?php echo $sub_val ? '' : 'style="display:none"'; ?>></video>
													<input type="hidden" name="<?php echo esc_attr( $sub_name ); ?>" value="<?php echo esc_attr( is_scalar( $sub_val ) ? $sub_val : '' ); ?>">
													<div class="mf-media-actions">
														<button type="button" class="mf-btn mf-btn-small mf-media-pick">ویدئو</button>
														<button type="button" class="mf-btn mf-btn-small mf-btn-ghost mf-media-clear">حذف</button>
													</div>
												</div>
											<?php elseif ( 'select' === $sub_type ) : ?>
													<select id="<?php echo esc_attr( $sub_id ); ?>" name="<?php echo esc_attr( $sub_name ); ?>" class="mf-input">
														<?php foreach ( ( isset( $sf['options'] ) ? $sf['options'] : array() ) as $ov => $ol ) : ?>
															<option value="<?php echo esc_attr( $ov ); ?>" <?php selected( $sub_val, $ov ); ?>><?php echo esc_html( $ol ); ?></option>
														<?php endforeach; ?>
													</select>
												<?php else : ?>
													<input id="<?php echo esc_attr( $sub_id ); ?>" name="<?php echo esc_attr( $sub_name ); ?>" type="text" class="mf-input" value="<?php echo esc_attr( is_scalar( $sub_val ) ? $sub_val : '' ); ?>">
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<script type="text/html" class="mf-row-tpl">
							<div class="mf-row">
								<div class="mf-row-head">
									<span class="mf-row-num">#0</span>
									<span class="mf-row-tools">
										<button type="button" class="mf-row-btn mf-row-up" title="بالا">▲</button>
										<button type="button" class="mf-row-btn mf-row-down" title="پایین">▼</button>
										<button type="button" class="mf-row-btn mf-row-del" title="حذف">✕</button>
									</span>
								</div>
								<div class="mf-row-fields">
									<?php foreach ( $sub as $sk => $sf ) : ?>
										<?php
										$tpl_name  = $name . '[__i__][' . $sk . ']';
										$tpl_type  = isset( $sf['type'] ) ? $sf['type'] : 'text';
										$tpl_label = isset( $sf['label'] ) ? $sf['label'] : $sk;
										?>
										<div class="mf-sub mf-sub-<?php echo esc_attr( $tpl_type ); ?>">
											<label class="mf-sub-label"><?php echo esc_html( $tpl_label ); ?></label>
											<?php if ( in_array( $tpl_type, array( 'textarea', 'textarea_html' ), true ) ) : ?>
												<textarea name="<?php echo esc_attr( $tpl_name ); ?>" rows="<?php echo intval( isset( $sf['rows'] ) ? $sf['rows'] : 2 ); ?>" class="mf-input mf-textarea"></textarea>
											<?php elseif ( 'image' === $tpl_type ) : ?>
												<div class="mf-media" data-input="<?php echo esc_attr( $tpl_name ); ?>">
													<img class="mf-media-preview" src="" alt="" style="display:none">
													<input type="hidden" name="<?php echo esc_attr( $tpl_name ); ?>" value="">
													<div class="mf-media-actions">
														<button type="button" class="mf-btn mf-btn-small mf-media-pick">تصویر</button>
														<button type="button" class="mf-btn mf-btn-small mf-btn-ghost mf-media-clear">حذف</button>
													</div>
												</div>
											<?php elseif ( 'video' === $tpl_type ) : ?>
												<div class="mf-media" data-input="<?php echo esc_attr( $tpl_name ); ?>" data-lib="video" data-title="انتخاب ویدئو">
													<video class="mf-media-preview" src="" controls muted preload="metadata" style="display:none"></video>
													<input type="hidden" name="<?php echo esc_attr( $tpl_name ); ?>" value="">
													<div class="mf-media-actions">
														<button type="button" class="mf-btn mf-btn-small mf-media-pick">ویدئو</button>
														<button type="button" class="mf-btn mf-btn-small mf-btn-ghost mf-media-clear">حذف</button>
													</div>
												</div>
											<?php else : ?>
												<input name="<?php echo esc_attr( $tpl_name ); ?>" type="text" class="mf-input" value="">
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</script>
						<button type="button" class="mf-btn mf-btn-add">+ افزودن ردیف</button>
					</div>
					<?php
					break;

				case 'text':
				default:
					printf(
						'<input id="%1$s" name="%2$s" type="text" class="mf-input" value="%3$s">',
						esc_attr( $id ),
						esc_attr( $name ),
						esc_attr( is_scalar( $value ) ? $value : '' )
					);
					break;
			}
			?>
			</div>
		</div>
		<?php
	}
}

new Mirrorfa_Admin();
