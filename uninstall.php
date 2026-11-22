<?php
/**
 * Removes every option the plugin created. Runs only when the plugin is deleted from WP admin.
 *
 * @package ClickAndSay
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete the plugin options for the current site.
 */
function clickandsay_uninstall_site() {
	global $wpdb;
	delete_option( 'clickandsay_settings' );
	// Short-lived "check connection" results, one per admin user.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_clickandsay_check_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_clickandsay_check_' ) . '%'
		)
	);
}

if ( is_multisite() ) {
	$clickandsay_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $clickandsay_site_ids as $clickandsay_site_id ) {
		switch_to_blog( $clickandsay_site_id );
		clickandsay_uninstall_site();
		restore_current_blog();
	}
} else {
	clickandsay_uninstall_site();
}
