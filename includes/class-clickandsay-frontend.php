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
