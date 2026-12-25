<?php

defined( 'ABSPATH' ) || exit;

/**
 * Add menu in admin bar.
 * From this menu, you can preload the cache files, clear entire domain cache or post cache (front & back-end).
 *
 * @since 1.3.5 Compatibility with qTranslate
 * @since 1.3.0 Compatibility with WPML
 * @since 1.0
 *
 * @param Object $wp_admin_bar Admin bar object.
 */
function lionboost_admin_bar( $wp_admin_bar ) {
	global $pagenow, $post;

	if ( ! empty( $_SERVER['REQUEST_URI'] ) && is_string( $_SERVER['REQUEST_URI'] ) ) {
		$uri = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		/**
		 * Filters to act on the referer url for the admin bar.
		 *
		 * @param string $uri Current uri
		 */
		$referer = (string) apply_filters( 'lionboost_admin_bar_referer', $uri );
		$referer = esc_url_raw( $referer );
		$referer = '&_wp_http_referer=' . rawurlencode( remove_query_arg( 'fl_builder', $referer ) );
	} else {
		$referer = '';
	}

	$has_cap = false;

	$capabilities = [
		'lionboost_manage_options',
		'lionboost_purge_cache',
		'lionboost_preload_cache',
	];

	foreach ( $capabilities as $cap ) {
		if ( current_user_can( $cap ) ) {
			$has_cap = true;
			break;
		}
	}

	if ( $has_cap ) {
		/**
		 * Parent.
		 */
		$wp_admin_bar->add_menu(
			[
				'id'    => 'lionboost',
				// This filter is documented in inc/Engine/Admin/Settings/Subscriber.php.
				'title' => wpm_apply_filters_typed( 'string', 'lionboost_menu_title', LIONBOOST_PLUGIN_NAME, 'adminbar' ),
				'href'  => current_user_can( 'lionboost_manage_options' ) ? admin_url( 'options-general.php?page=' . LIONBOOST_PLUGIN_SLUG ) : false,
			]
		);
	}

	if ( current_user_can( 'lionboost_manage_options' ) ) {
		/**
		 * Settings.
		 */
		$wp_admin_bar->add_menu(
			[
				'parent' => 'lionboost',
				'id'     => 'lionboost-settings',
				'title'  => __( 'Settings', 'lionboost' ),
				'href'   => admin_url( 'options-general.php?page=' . LIONBOOST_PLUGIN_SLUG ),
			]
		);
	}

	if ( current_user_can( 'lionboost_purge_cache' ) ) {
		/**
		 * Purge Cache.
		 */
		$action = 'purge_cache';

		$i18n_plugin = lionboost_has_i18n();

		if ( $i18n_plugin ) {
			// Parent.
			$wp_admin_bar->add_menu(
				[
					'parent' => 'lionboost',
					'id'     => 'purge-all',
					'title'  => (bool) get_lionboost_option( 'manual_preload', false ) ? __( 'Clear and Preload Cache', 'lionboost' ) : __( 'Clear Cache', 'lionboost' ),
				]
			);

			$langlinks_default = [];

			// Add submenu for each active langs.
			switch ( $i18n_plugin ) {
				case 'wpml':
					$langlinks = get_lionboost_wpml_langs_for_admin_bar();
					break;
				case 'qtranslate':
					$langlinks = get_lionboost_qtranslate_langs_for_admin_bar();
					break;
				case 'qtranslate-x':
					$langlinks = get_lionboost_qtranslate_langs_for_admin_bar( 'x' );
					break;
				case 'polylang':
					$langlinks = get_lionboost_polylang_langs_for_admin_bar();
					break;
				default:
					/**
					 * Filters the value of the lang links menu
					 *
					 * @param array $langlinks Array of languages.
					 */
					$langlinks = apply_filters( 'lionboost_i18n_admin_bar_menu', [] );

					if ( ! is_array( $langlinks ) ) {
						$langlinks = $langlinks_default;
					}
			}

			if ( $langlinks ) {
				if ( 'wpml' !== $i18n_plugin ) {
					// Add subemnu "All langs" (the one for WPML is already printed).
					$wp_admin_bar->add_menu(
						[
							'parent' => 'purge-all',
							'id'     => 'purge-all-all',
							'title'  => '<div class="dashicons-before dashicons-admin-site" style="line-height:1.5"> ' . __( 'All languages', 'lionboost' ) . '</div>',
							'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=' . $action . '&type=all&lang=all' . $referer ), $action . '_all' ),
						]
					);
				}

				foreach ( $langlinks as $lang ) {
					$wp_admin_bar->add_menu(
						[
							'parent' => 'purge-all',
							'id'     => 'purge-all-' . $lang['code'],
							'title'  => $lang['flag'] . '&nbsp;' . $lang['anchor'],
							'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=' . $action . '&type=all&lang=' . $lang['code'] . $referer ), $action . '_all' ),
						]
					);
				}
			}
		} else {
			// Purge All.
			$wp_admin_bar->add_menu(
				[
					'parent' => 'lionboost',
					'id'     => 'purge-all',
					'title'  => (bool) get_lionboost_option( 'manual_preload', false ) ? __( 'Clear and Preload Cache', 'lionboost' ) : __( 'Clear Cache', 'lionboost' ),
					'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=' . $action . '&type=all' . $referer ), $action . '_all' ),
				]
			);
		}

		/**
		 * Filters the lionboost clear post admin bar menu.
		 *
		 * @since 3.11.4
		 *
		 * @param bool  $should_skip Should skip adding clear post to lionboost option in admin bar.
		 * @param type  $post Post object.
		 */
		if ( ! apply_filters( 'lionboost_skip_admin_bar_cache_purge_option', false, $post ) && lionboost_can_display_options() ) {
			if ( is_admin() ) {
				/**
				 * Purge a post.
				 */
				if ( $post && 'post.php' === $pagenow && isset( $_GET['action'], $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$wp_admin_bar->add_menu(
						[
							'parent' => 'lionboost',
							'id'     => 'purge-post',
							'title'  => __( 'Clear this post', 'lionboost' ),
							'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=' . $action . '&type=post-' . $post->ID . $referer ), $action . '_post-' . $post->ID ),
						]
					);

				}
			} else {
				/**
				 * Purge this URL (frontend).
				 */
				$wp_admin_bar->add_menu(
					[
						'parent' => 'lionboost',
						'id'     => 'purge-url',
						'title'  => __( 'Purge this URL', 'lionboost' ),
						'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=' . $action . '&type=url' . $referer ), $action . '_url' ),
					]
				);
			}
		}
	}

	if ( current_user_can( 'lionboost_purge_sucuri_cache' ) ) {
		/**
		 * Purge Sucuri cache if Sucuri is active.
		 */
		if ( get_lionboost_option( 'sucury_waf_cache_sync', 0 ) ) {
			$action = 'lionboost_purge_sucuri';

			$wp_admin_bar->add_menu(
				[
					'parent' => 'lionboost',
					'id'     => 'purge-sucuri',
					'title'  => __( 'Purge Sucuri cache', 'lionboost' ),
					'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=' . $action . $referer ), $action ),
				]
			);
		}
	}

	/**
	 * Fires when adding LionBoost admin bar items
	 *
	 * @since 3.6
	 *
	 * @param WP_Admin_Bar $wp_admin_bar WP_Admin_Bar instance, passed by reference.
	 */
	do_action( 'lionboost_admin_bar_items', $wp_admin_bar );

	if ( current_user_can( 'lionboost_manage_options' ) ) {
		/**
		 * Go to LionBoost Documentation.
		 */
		$wp_admin_bar->add_menu(
			[
				'parent' => 'lionboost',
				'id'     => 'docs',
				'title'  => __( 'Documentation', 'lionboost' ),
				'href'   => get_lionboost_documentation_url(),
			]
		);
	}
}
add_action( 'admin_bar_menu', 'lionboost_admin_bar', PHP_INT_MAX - 10 );
