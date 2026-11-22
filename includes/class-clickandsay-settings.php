<?php
/**
 * Option storage and sanitising.
 *
 * @package ClickAndSay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads and sanitises the single option array `clickandsay_settings`.
 */
class ClickAndSay_Settings {

	const OPTION = 'clickandsay_settings';

	/**
	 * Default values. The widget stays off until the admin turns it on.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'    => 0,
			'token'      => '',
			'visibility' => 'everyone',
			'roles'      => array(),
		);
	}

	/**
	 * Current settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	/**
	 * Project keys look like the ones in ClickAndSay feedback links: 10-40 lowercase letters and digits.
	 *
	 * @param string $token Raw input.
	 * @return string Clean key or empty string.
	 */
	public static function clean_token( $token ) {
		$token = strtolower( trim( sanitize_text_field( (string) $token ) ) );
		// Accept a full feedback link too and pull the key out of it.
		if ( preg_match( '/[?&](?:feedback|t)=([a-z0-9]{10,40})(?:[&#]|$)/', $token, $m ) ) {
			$token = $m[1];
		}
		return preg_match( '/^[a-z0-9]{10,40}$/', $token ) ? $token : '';
	}

	/**
	 * Settings API sanitize callback.
	 *
	 * @param mixed $input Raw form values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$out   = self::defaults();

		$out['enabled'] = empty( $input['enabled'] ) ? 0 : 1;

		$raw_token    = isset( $input['token'] ) ? (string) $input['token'] : '';
		$out['token'] = self::clean_token( $raw_token );
		if ( '' !== trim( $raw_token ) && '' === $out['token'] ) {
			$out['token'] = self::get()['token'];
			add_settings_error( self::OPTION, 'clickandsay_bad_token', __( 'That project key does not look right. It is the part after "feedback=" in your ClickAndSay link.', 'clickandsay' ) );
		}

		$vis               = isset( $input['visibility'] ) ? sanitize_key( $input['visibility'] ) : 'everyone';
		$out['visibility'] = in_array( $vis, array( 'everyone', 'logged_in', 'roles' ), true ) ? $vis : 'everyone';

		$valid_roles  = array_keys( wp_roles()->get_names() );
		$roles        = isset( $input['roles'] ) && is_array( $input['roles'] ) ? array_map( 'sanitize_key', $input['roles'] ) : array();
		$out['roles'] = array_values( array_intersect( $roles, $valid_roles ) );

		if ( 'roles' === $out['visibility'] && empty( $out['roles'] ) ) {
			add_settings_error( self::OPTION, 'clickandsay_no_roles', __( 'Pick at least one role, otherwise nobody sees the widget.', 'clickandsay' ), 'warning' );
		}

		return $out;
	}
}
