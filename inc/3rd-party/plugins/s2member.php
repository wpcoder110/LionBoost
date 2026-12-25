<?php

defined( 'ABSPATH' ) || exit;

/**
 * Excludes s2 Member dynamic file from saving as static resource
 *
 * @since 2.11.4
 *
 * @param array $excluded_files Array of excluded files.
 */
function lionboost_exclude_s2member_dynamic_files( $excluded_files ) {
	$excluded_files[] = lionboost_clean_exclude_file( trailingslashit( plugins_url() ) . 's2member/s2member-o.php' );

	return $excluded_files;
}
add_action( 'lionboost_exclude_static_dynamic_resources', 'lionboost_exclude_s2member_dynamic_files' );
