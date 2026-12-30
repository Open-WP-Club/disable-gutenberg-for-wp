<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * @package Disable_Gutenberg_For_WP
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function dgwp_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'dgwp_keep_data' ) ) {
		return;
	}

	delete_option( 'dgwp_disabled_post_types' );

	delete_option( 'dgwp_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $dgwp_site_id ) {
		switch_to_blog( $dgwp_site_id );
		dgwp_uninstall_site();
		restore_current_blog();
	}
} else {
	dgwp_uninstall_site();
}
