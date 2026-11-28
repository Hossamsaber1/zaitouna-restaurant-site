<?php
/**
 * Zaitouna theme setup.
 *
 * @package Zaitouna
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/main.css' );

		// Arabic-first demo site.
		load_theme_textdomain( 'zaitouna', get_template_directory() . '/languages' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'zaitouna-main',
			get_template_directory_uri() . '/assets/css/main.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
);

// Strip WP emoji bloat from the front end.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
