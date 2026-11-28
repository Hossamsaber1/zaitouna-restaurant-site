<?php
/**
 * Bootstrap for the Zaitouna demo: loads Contact Form 7 and seeds the
 * reservation form on first run, so the site works right after
 * `docker compose up` with zero manual steps.
 *
 * @package Zaitouna
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load Contact Form 7 if it is bundled with the image but not yet activated
 * (fresh container). On shared hosting the client activates it normally.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WPCF7' ) && file_exists( WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php' ) ) {
			require_once WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php';
		}
	},
	1
);

/**
 * Seed the reservation form once.
 */
add_action(
	'init',
	function () {
		if ( ! class_exists( 'WPCF7_ContactForm' ) || get_option( 'zaitouna_reservation_form' ) ) {
			return;
		}

		$form_markup = implode(
			"\n",
			array(
				'<div class="zt-form">',
				'  <div class="zt-form__row">',
				'    [text* your-name placeholder "الاسم بالكامل"]',
				'    [tel* your-phone placeholder "رقم الموبايل"]',
				'  </div>',
				'  <div class="zt-form__row">',
				'    [date* visit-date]',
				'    [time* visit-time]',
				'  </div>',
				'  <div class="zt-form__row">',
				'    [select* guests "1 - 2" "3 - 4" "5 - 8" "عزومة (أكتر من 8)"]',
				'    [select area "ركن العائلات" "ترابيزة جنب الشباك" "مكان هادي"]',
				'  </div>',
				'  [textarea notes x3 placeholder "أي طلبات خاصة؟"]',
				'  [submit class:zt-btn "أكد الحجز"]',
				'</div>',
			)
		);

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'wpcf7_contact_form',
				'post_title'   => 'Reservation',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		update_post_meta( $post_id, '_form', $form_markup );
		update_post_meta(
			$post_id,
			'_mail',
			array(
				'active'    => true,
				'subject'   => 'حجز جديد من الموقع: [your-name]',
				'sender'    => '[your-name] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
				'recipient' => get_option( 'admin_email' ),
				'body'      => "الاسم: [your-name]\nالموبايل: [your-phone]\nالتاريخ: [visit-date]\nالوقت: [visit-time]\nعدد الأفراد: [guests]\nالمكان: [area]\nملاحظات: [notes]",
			)
		);

		update_option( 'zaitouna_reservation_form', $post_id );
	},
	20
);
