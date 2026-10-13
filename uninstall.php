<?php
/**
 * Removes the plugin setting when the plugin is deleted.
 *
 * @package Sincra
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'sincra_account_id' );
