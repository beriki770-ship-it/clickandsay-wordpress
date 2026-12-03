<?php
/**
 * Loads client.js on the public site.
 *
 * @package ClickAndSay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues the widget script in the footer for the chosen visitors.
 */
class ClickAndSay_Frontend {

	/**
	 * Hook in.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_head', array( __CLASS__, 'print_verify_meta' ) );
	}

	/**
	 * Ownership proof for ClickAndSay: a hash of the project key, never the key itself.
	 * Same formula as the server (fx_site_plugin_proof), so it must stay byte for byte.
	 *
	 * @param string $token Project key.
	 * @return string
	 */
	public static function verify_code( $token ) {
		return 'wp-' . substr( hash( 'sha256', 'clickandsay-verify:' . $token ), 0, 32 );
	}

	/**
	 * Print the ownership meta tag on the public front end once a project key is saved.
	 * Independent of the on/off switch and visitor rules: the check is made by an anonymous server fetch.
	 */
	public static function print_verify_meta() {
		if ( is_admin() ) {
			return;
		}
		$s = ClickAndSay_Settings::get();
		if ( empty( $s['token'] ) ) {
			return;
		}
		echo '<meta name="clickandsay-verify" content="' . esc_attr( self::verify_code( $s['token'] ) ) . '" />' . "\n";
	}

	/**
	 * Whether the current visitor should get the widget.
	 *
	 * @param array $s Settings.
	 * @return bool
	 */
	public static function visitor_allowed( $s ) {
		if ( 'logged_in' === $s['visibility'] ) {
			return is_user_logged_in();
		}
		if ( 'roles' === $s['visibility'] ) {
			if ( ! is_user_logged_in() ) {
				return false;
			}
			$user = wp_get_current_user();
			return (bool) array_intersect( (array) $user->roles, (array) $s['roles'] );
		}
		return true;
	}

	/**
	 * Enqueue client.js. Never in wp-admin, never before the admin turned it on.
	 */
	public static function enqueue() {
		if ( is_admin() ) {
			return;
		}
		$s = ClickAndSay_Settings::get();
		if ( empty( $s['enabled'] ) || ! self::visitor_allowed( $s ) ) {
			return;
		}
		/**
		 * Filters whether the widget loads on the current request.
		 *
		 * @param bool $load True to load.
		 */
		if ( ! apply_filters( 'clickandsay_load_widget', true ) ) {
			return;
		}
		wp_enqueue_script(
			'clickandsay-client',
			CLICKANDSAY_BASE . 'client.js',
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- remote script, its own cache headers; a ?ver= would change the URL client.js reads its base from.
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
