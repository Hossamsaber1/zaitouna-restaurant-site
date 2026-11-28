<?php
/**
 * Zaitouna security hardening (must-use plugin, loads on every request).
 *
 * - Security headers (defence in depth with the reverse proxy).
 * - XML-RPC off, version strings hidden, author-enumeration blocked.
 * - Simple login rate limiting (5 tries / 15 minutes per IP+username).
 *
 * @package Zaitouna
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Headers
 * ---------------------------------------------------------------------- */
add_action(
	'send_headers',
	function () {
		if ( headers_sent() ) {
			return;
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
	}
);

/* -------------------------------------------------------------------------
 * Reduce attack surface
 * ---------------------------------------------------------------------- */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'style_loader_src', 'zaitouna_strip_version_query', 999 );
add_filter( 'script_loader_src', 'zaitouna_strip_version_query', 999 );

function zaitouna_strip_version_query( $src ) {
	return remove_query_arg( 'ver', $src );
}

// Block ?author=N enumeration.
add_action(
	'template_redirect',
	function () {
		if ( is_author() && ! is_admin() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);

/* -------------------------------------------------------------------------
 * Login rate limiting
 * ---------------------------------------------------------------------- */
const ZAITOUNA_LOGIN_MAX    = 5;
const ZAITOUNA_LOGIN_WINDOW = 15 * MINUTE_IN_SECONDS;

function zaitouna_login_key( $username ) {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return 'zaitouna_login_' . md5( $ip . '|' . strtolower( (string) $username ) );
}

add_filter(
	'authenticate',
	function ( $user, $username ) {
		$attempts = (int) get_transient( zaitouna_login_key( $username ) );
		if ( $attempts >= ZAITOUNA_LOGIN_MAX ) {
			return new WP_Error(
				'zaitouna_rate_limited',
				__( 'Too many login attempts. Please try again in 15 minutes.', 'zaitouna' )
			);
		}
		return $user;
	},
	30,
	2
);

add_action(
	'wp_login_failed',
	function ( $username ) {
		$key      = zaitouna_login_key( $username );
		$attempts = (int) get_transient( $key );
		set_transient( $key, $attempts + 1, ZAITOUNA_LOGIN_WINDOW );
	}
);

add_action(
	'wp_login',
	function ( $user_login ) {
		delete_transient( zaitouna_login_key( $user_login ) );
	}
);

// Neutral login error messages (do not reveal whether the username exists).
add_filter(
	'login_errors',
	function () {
		return __( 'Login failed. Check your credentials and try again.', 'zaitouna' );
	}
);
