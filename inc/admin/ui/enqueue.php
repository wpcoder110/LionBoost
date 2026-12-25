<?php

defined( 'ABSPATH' ) || exit;

/**
 * Add the CSS and JS files for LionBoost options page
 *
 * @since 1.0.0
 */
function lionboost_add_admin_css_js() {
	$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

	wp_enqueue_style( 'lb-admin', LIONBOOST_ASSETS_CSS_URL . 'lb-admin' . $suffix . '.css', null, LIONBOOST_VERSION );
	wp_enqueue_script( 'micromodal', LIONBOOST_ASSETS_JS_URL . 'micromodal.min.js', null, '0.4.10', true );
	wp_enqueue_script( 'lb-admin', LIONBOOST_ASSETS_JS_URL . 'lb-admin' . $suffix . '.js', [ 'micromodal', 'wp-api-fetch', 'wp-polyfill', 'wp-url' ], LIONBOOST_VERSION, true );

	wp_localize_script(
		'lb-admin',
		'lionboost_ajax_data',
		/**
		 * Filters the data passed to the localize script function for LionBoost admin JS
		 *
		 * @since 3.7.4
		 *
		 * @param array $data Localize script data.
		 */
		apply_filters(
			'lionboost_localize_admin_script',
			[
				'nonce' => wp_create_nonce( 'lionboost-ajax' ),
			]
		)
	);

	if ( is_rtl() ) {
		wp_enqueue_style( 'lb-admin-rtl', LIONBOOST_ASSETS_CSS_URL . 'lb-admin-rtl' . $suffix . '.css', null, LIONBOOST_VERSION );
	}
}
add_action( 'admin_print_styles-settings_page_' . LIONBOOST_PLUGIN_SLUG, 'lionboost_add_admin_css_js' );

/**
 * Add the CSS and JS files for LionBoost settings and plugin management
 *
 * @since 2.1
 */
function lionboost_enqueue_admin_controls( $screen ) {
	if ( ! in_array( $screen, [ 'plugins.php', 'settings_page_' . LIONBOOST_PLUGIN_SLUG ], true ) ) {
		return;
	}

	wp_enqueue_script( 'lb-admin-common', LIONBOOST_ASSETS_JS_URL . 'lb-admin-common.js', [ 'jquery' ], LIONBOOST_VERSION, true );
	wp_enqueue_style( 'lb-admin-common', LIONBOOST_ASSETS_CSS_URL . 'lb-admin-common.css', [], LIONBOOST_VERSION );
}
add_action( 'admin_enqueue_scripts', 'lionboost_enqueue_admin_controls', 11 );

// Remove the action hook - the new Tracking system handles this.


/**
 * Add CSS & JS files for the Imagify installation call to action
 *
 * @since 2.7
 */
function lionboost_enqueue_modal_plugin() {
	$boxes = get_user_meta( get_current_user_id(), 'lionboost_boxes', true );

	if ( defined( 'IMAGIFY_VERSION' ) || in_array( 'lionboost_imagify_notice', (array) $boxes, true ) || 1 === get_option( 'lionboost_dismiss_imagify_notice' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	wp_enqueue_style( 'plugin-install' );

	wp_enqueue_script( 'plugin-install' );
	wp_enqueue_script( 'updates' );
	add_thickbox();
}
add_action( 'admin_print_styles-media-new.php', 'lionboost_enqueue_modal_plugin' );
add_action( 'admin_print_styles-upload.php', 'lionboost_enqueue_modal_plugin' );
add_action( 'admin_print_styles-settings_page_' . LIONBOOST_PLUGIN_SLUG, 'lionboost_enqueue_modal_plugin' );
