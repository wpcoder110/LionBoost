<?php

defined( 'ABSPATH' ) || exit;

/**
 * Link to the configuration page of the plugin, support & documentation
 *
 * @since 1.0
 *
 * @param array $actions Array of links to display.
 * @return array Updated array of links
 */
function lionboost_settings_action_links( $actions ) {
	if ( ! current_user_can( 'lionboost_manage_options' ) ) {
		return $actions;
	}

	array_unshift( $actions, sprintf( '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>', esc_url( get_lionboost_documentation_url() ), __( 'Docs', 'lionboost' ) ) );

	array_unshift( $actions, sprintf( '<a href="%s">%s</a>', admin_url( 'options-general.php?page=' . LIONBOOST_PLUGIN_SLUG ), __( 'Settings', 'lionboost' ) ) );

	return $actions;
}
add_filter( 'plugin_action_links_' . plugin_basename( LIONBOOST_FILE ), 'lionboost_settings_action_links' );

/**
 * Add a link "Purge this cache" in the post edit area
 *
 * @since 1.0
 *
 * @param array  $actions An array of row action links.
 * @param object $post The post object.
 * @return array Updated array of row action links
 */
function lionboost_post_row_actions( $actions, $post ) {

	if ( ! lionboost_can_display_options() ) {
		return $actions;
	}

	if ( ! current_user_can( 'lionboost_purge_posts' ) ) {
		return $actions;
	}

	$cpts = get_post_types(
		[
			'public' => true,
		],
		'objects'
	);

	/**
	 * Filters the post type on row actions.
	 *
	 * @since 3.11.4
	 *
	 * @param array $cpts Post Types.
	 */
	$cpts = apply_filters( 'lionboost_skip_post_row_actions', $cpts );

	if ( ! isset( $cpts[ $post->post_type ] ) ) {
		return $actions;
	}

	$url                     = wp_nonce_url( admin_url( 'admin-post.php?action=purge_cache&type=post-' . $post->ID ), 'purge_cache_post-' . $post->ID );
	$actions['lionboost_purge'] = sprintf( '<a href="%s">%s</a>', $url, __( 'Clear this cache', 'lionboost' ) );

	return $actions;
}
add_filter( 'page_row_actions', 'lionboost_post_row_actions', 10, 2 );
add_filter( 'post_row_actions', 'lionboost_post_row_actions', 10, 2 );

/**
 * Add a link "Purge this cache" in the user edit area
 *
 * @since 2.6.12
 * @param array  $actions An array of row action links.
 * @param object $user The user object.
 * @return array Updated array of row action links
 */
function lionboost_user_row_actions( $actions, $user ) {
	if ( ! current_user_can( 'lionboost_purge_users' ) || ! get_lionboost_option( 'cache_logged_user', false ) ) {
		return $actions;
	}

	$url                     = wp_nonce_url( admin_url( 'admin-post.php?action=purge_cache&type=user-' . $user->ID ), 'purge_cache_user-' . $user->ID );
	$actions['lionboost_purge'] = sprintf( '<a href="%s">%s</a>', $url, __( 'Clear this cache', 'lionboost' ) );

	return $actions;
}
add_filter( 'user_row_actions', 'lionboost_user_row_actions', 10, 2 );

/**
 * Manage the dismissed boxes.
 *
 * @since 3.6   Reverse dependency with lionboost_dismiss_box().
 * @since 2.4   Add a delete_transient on function name (box name).
 * @since 1.3.0 $args can replace $_GET when called internally.
 * @since 1.1.10
 *
 * @param array $args An array of query args. Should not be used: see lionboost_dismiss_box().
 */
function lionboost_dismiss_boxes( $args = [] ) {
	global $pagenow;

	$args = empty( $args ) ? $_GET : $args; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! isset( $args['box'], $args['action'], $args['_wpnonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $args['_wpnonce'], "{$args['action']}_{$args['box']}" ) ) {
		if ( lionboost_get_constant( 'DOING_AJAX' ) ) {
			wp_send_json( [ 'error' => 1 ] );
		} else {
			wp_nonce_ays( '' );
		}
		return;
	}

	if ( ! current_user_can( 'lionboost_manage_options' ) ) {
		wp_nonce_ays( '' );
	}

	lionboost_dismiss_box( $args['box'] );

	if ( 'admin-post.php' === $pagenow ) {
		if ( lionboost_get_constant( 'DOING_AJAX' ) ) {
			wp_send_json( [ 'error' => 0 ] );
		} else {
			$redirect = ! empty( $args['redirect'] )
				? wp_validate_redirect( esc_url_raw( wp_unslash( $args['redirect'] ) ), admin_url() )
				: esc_url_raw( wp_get_referer() );

			wp_safe_redirect( $redirect );
			lionboost_get_constant( 'LIONBOOST_IS_TESTING', false ) ? wp_die() : exit;
		}
	}
}
add_action( 'wp_ajax_lionboost_ignore', 'lionboost_dismiss_boxes' );
add_action( 'admin_post_lionboost_ignore', 'lionboost_dismiss_boxes' );

/**
 * Renew the plugin modification warning on plugin de/activation
 *
 * @since 1.3.0
 *
 * @param string $plugin plugin name.
 */
function lionboost_dismiss_plugin_box( $plugin ) {
	if ( plugin_basename( LIONBOOST_FILE ) !== $plugin ) {
		lionboost_renew_box( 'lionboost_warning_plugin_modification' );
	}
}
add_action( 'activated_plugin', 'lionboost_dismiss_plugin_box' );
add_action( 'deactivated_plugin', 'lionboost_dismiss_plugin_box' );

/**
 * Display a prevention message when enabling or disabling a plugin can be in conflict with LionBoost
 *
 * @since 1.3.0
 */
function lionboost_deactivate_plugin() {
	if ( ! isset( $_GET['plugin'], $_GET['_wpnonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'deactivate_plugin' ) ) {
		wp_nonce_ays( '' );
	}

	if ( ! current_user_can( 'lionboost_manage_options' ) ) {
		wp_nonce_ays( '' );
	}

	deactivate_plugins( sanitize_text_field( wp_unslash( $_GET['plugin'] ) ) );

	wp_safe_redirect( wp_get_referer() );
	die();
}
add_action( 'admin_post_deactivate_plugin', 'lionboost_deactivate_plugin' );

/**
 * This function will force the direct download of the plugin's options, compressed.
 *
 * @since 2.2
 */
function lionboost_do_options_export() {
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'lionboost_export' ) ) {
		wp_nonce_ays( '' );
	}

	if ( ! current_user_can( 'lionboost_manage_options' ) ) {
		wp_nonce_ays( '' );
	}

	list( $filename, $options ) = lionboost_export_options();
	nocache_headers();
	@header( 'Content-Type: application/json' );
	@header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	@header( 'Content-Transfer-Encoding: binary' );
	@header( 'Content-Length: ' . strlen( $options ) );
	@header( 'Connection: close' );
	echo $options; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit();
}
add_action( 'admin_post_lionboost_export', 'lionboost_do_options_export' );

if ( ! defined( 'DOING_AJAX' ) && ! defined( 'DOING_AUTOSAVE' ) ) {
	add_action( 'admin_init', 'lionboost_init_cache_dir' );
	add_action( 'admin_init', 'lionboost_maybe_generate_advanced_cache_file' );
	add_action( 'admin_init', 'lionboost_maybe_generate_config_files' );
}

/**
 * Regenerate the advanced-cache.php file if an issue is detected.
 *
 * @since 2.6
 */
function lionboost_maybe_generate_advanced_cache_file() {
	if ( ! defined( 'LIONBOOST_ADVANCED_CACHE' ) || ( defined( 'LIONBOOST_ADVANCED_CACHE_PROBLEM' ) && LIONBOOST_ADVANCED_CACHE_PROBLEM ) ) {
		lionboost_generate_advanced_cache_file();
	}
}

/**
 * Regenerate config file if an issue is detected.
 *
 * @since 2.6.5
 */
function lionboost_maybe_generate_config_files() {
	$home = get_lionboost_parse_url( lionboost_get_home_url() );

	$path = ( ! empty( $home['path'] ) ) ? str_replace( '/', '.', untrailingslashit( $home['path'] ) ) : '';

	if ( ! file_exists( LIONBOOST_CONFIG_PATH . strtolower( $home['host'] ) . $path . '.php' ) ) {
		lionboost_generate_config_file();
	}
}

/**
 * Handle LionBoost settings import.
 *
 * @since 3.0 Hooked on admin_post now
 * @since 2.10.7
 * @author Remy Perona
 *
 * @return void
 */
function lionboost_handle_settings_import() {
	check_ajax_referer( 'lionboost_import_settings', 'lionboost_import_settings_nonce' );

	if ( ! current_user_can( 'lionboost_manage_options' ) ) {
		lionboost_settings_import_redirect( __( 'Settings import failed: you do not have the permissions to do this.', 'lionboost' ), 'error' );
	}

	if ( ! isset( $_FILES['import'] ) || ( isset( $_FILES['import']['size'] ) && 0 === $_FILES['import']['size'] ) ) {
		lionboost_settings_import_redirect( __( 'Settings import failed: no file uploaded.', 'lionboost' ), 'error' );
	}

	if ( isset( $_FILES['import']['name'] ) && ! preg_match( '/lionboost-settings(?:-.*)?-20\d{2}-\d{2}-\d{2}-[a-f0-9]{13}\.json/', sanitize_file_name( $_FILES['import']['name'] ) ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
		lionboost_settings_import_redirect( __( 'Settings import failed: incorrect filename. Only JSON format is supported.', 'lionboost' ), 'error' );
	}

	add_filter( 'mime_types', 'lionboost_allow_json_mime_type' );
	add_filter( 'wp_check_filetype_and_ext', 'lionboost_check_json_filetype', 10, 4 );

	$mimes     = get_allowed_mime_types();
	$mimes     = lionboost_allow_json_mime_type( $mimes );
	$file_data = wp_check_filetype_and_ext( $_FILES['import']['tmp_name'], sanitize_file_name( $_FILES['import']['name'] ), $mimes ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotValidated

	if ( 'application/json' !== $file_data['type'] ) {
		lionboost_settings_import_redirect( __( 'Settings import failed: only JSON format is supported for security reasons.', 'lionboost' ), 'error' );
	}

	$_post_action       = isset( $_POST['action'] ) ? wp_unslash( sanitize_key( $_POST['action'] ) ) : '';
	$_POST['action']    = 'wp_handle_sideload';
	$overrides          = [];
	$overrides['mimes'] = $mimes;
	$file               = wp_handle_sideload( $_FILES['import'], $overrides ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash

	if ( isset( $file['error'] ) ) {
		lionboost_settings_import_redirect( __( 'Settings import failed: ', 'lionboost' ) . $file['error'], 'error' );
	}

	$_POST['action'] = $_post_action;
	$settings        = lionboost_direct_filesystem()->get_contents( $file['file'] );
	remove_filter( 'mime_types', 'lionboost_allow_json_mime_type' );
	remove_filter( 'wp_check_filetype_and_ext', 'lionboost_check_json_filetype', 10 );

	$settings = json_decode( $settings, true );

	if ( ! is_array( $settings ) ) {
		lionboost_settings_import_redirect( __( 'Settings import failed: unexpected file content.', 'lionboost' ), 'error' );
	}

	lionboost_put_content( $file['file'], '' );
	lionboost_direct_filesystem()->delete( $file['file'] );

	if ( is_array( $settings ) ) {
		$options_api        = new LionBoost\Admin\Options( 'lionboost_' );
		$current_options    = $options_api->get( 'settings', [] );
		$regenerate_configs = false;

		$settings['secret_cache_key'] = $current_options['secret_cache_key'];
		$settings['minify_css_key']   = $current_options['minify_css_key'];
		$settings['minify_js_key']    = $current_options['minify_js_key'];
		$settings['version']          = $current_options['version'];
		if ( ! empty( $settings['cache_webp'] ) && apply_filters( 'lionboost_disable_webp_cache', false ) ) {
			$settings['cache_webp'] = 0;
		}

		if ( $settings['cache_mobile'] && ! $settings['do_caching_mobile_files'] ) {
			$settings['do_caching_mobile_files'] = 1;
			$regenerate_configs                  = true;
		}

		$options_api->set( 'settings', $settings );

		/**
		 * Fires after imported settings have been saved.
		 *
		 * @since 3.16
		 *
		 * @param boolean $regenerate_configs Returns whether to regenerate config.
		 */
		do_action( 'lionboost_after_save_import', $regenerate_configs );

		lionboost_settings_import_redirect( __( 'Settings imported and saved.', 'lionboost' ), 'updated' );
	}
}
add_action( 'admin_post_lionboost_import_settings', 'lionboost_handle_settings_import' );

// Folders created later (fonts, background CSS) or removed by a cache clear get their rules back.
add_action( 'admin_init', 'lionboost_protect_directories' );
