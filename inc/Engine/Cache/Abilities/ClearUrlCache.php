<?php
declare(strict_types=1);

namespace LionBoost\Engine\Cache\Abilities;

use LionBoost\Engine\Abilities\AbilitiesInterface;

class ClearUrlCache implements AbilitiesInterface {
	/**
	 * Registers the ability to purge the cache for one or more URLs.
	 */
	public function register(): void {
		if ( ! function_exists( 'wp_register_ability' ) ) {
			return;
		}

		wp_register_ability(
			'lionboost/clear-url-cache',
			[
				'label'               => __( 'Clear URL cache', 'lionboost' ),
				'description'         => _x(
					'Clears LionBoost cache for specific URL(s), not a full purge. Before calling: list the URL(s), ask "Confirm you want to clear cache for this url?" (use "these" if plural), and wait for a yes in the same turn. On success (success: true, error empty): say the cache was cleared and will regenerate on next visit. On failure: error is an object of url => reason; report each failed URL with its own reason, not a generic message.',
					'Ability description',
					'lionboost'
					),
				'category'            => 'lionboost-cache',
				'input_schema'        => [
					'type'       => 'object',
					'properties' => [
						'url' => [
							// No "format: uri": core sanitizes it with sanitize_url() before execute(),
							// which alters the raw value and hides invalid URLs.
							'anyOf'       => [
								[
									'type' => 'string',
								],
								[
									'type'     => 'array',
									'items'    => [
										'type' => 'string',
									],
									'minItems' => 1,
								],
							],
							'description' => __( 'A single absolute URL, including the scheme (http:// or https://), or an array of such URLs whose cache should be purged.', 'lionboost' ),
						],
					],
					'required'   => [ 'url' ],
				],
				'output_schema'       => [
					'type'       => 'object',
					'properties' => [
						'success' => [
							'type'        => 'boolean',
							'description' => __( 'Indicates whether the url cache was succesfully purged', 'lionboost' ),
						],
						'error'   => [
							'type'                 => 'object',
							'additionalProperties' => [
								'type' => 'string',
							],
							'description'          => __( 'Object keyed by URL for each URL whose cache could not be purged, with the reason as the value.', 'lionboost' ),
						],
					],
				],
				'execute_callback'    => [ $this, 'execute' ],
				'permission_callback' => [ $this, 'check_permissions' ],
				'meta'                => [
					'mcp'          => [
						'public' => true,
					],
					'show_in_rest' => true,
					'annotations'  => [
						'readonly'    => false,
						'destructive' => false,
						'idempotent'  => false,
					],
				],
			]
		);
	}

	/**
	 * Checks if the current user has permission to execute this ability.
	 *
	 * @return bool
	 */
	public function check_permissions(): bool {
		return current_user_can( 'lionboost_manage_options' );
	}

	/**
	 * Executes the ability to purge the cache for one or more URLs.
	 *
	 * @param array $input The input data containing a single URL string or an array of URL strings to purge.
	 *
	 * @return array
	 */
	public function execute( $input = null ): array {
		$urls = $input['url'];
		$urls = is_array( $urls ) ? array_unique( $urls ) : [ $urls ];

		$valid_urls = [];
		$error      = [];
		$site_host  = wp_parse_url( home_url(), PHP_URL_HOST );

		foreach ( $urls as $url ) {
			// Check if url format is valid.
			if ( false === filter_var( $url, FILTER_VALIDATE_URL ) ) {
				$error[ $url ] = __( 'URL format is invalid.', 'lionboost' );
				continue;
			}

			// Check if url belongs to site.
			if ( wp_parse_url( $url, PHP_URL_HOST ) !== $site_host ) {
				$error[ $url ] = __( 'URL does not belong to this site.', 'lionboost' );
				continue;
			}

			// Check if url is from admin.
			if ( strpos( $url, admin_url() ) === 0 ) {
				$error[ $url ] = __( 'URL is an admin page.', 'lionboost' );
				continue;
			}

			// Check if a url is home and clean separately.
			if ( trailingslashit( $url ) === trailingslashit( home_url() ) ) {
				lionboost_clean_home();

				continue;
			}

			$valid_urls[] = $url;
		}

		$cleaned_urls = ! empty( $valid_urls ) ? lionboost_clean_files( $valid_urls ) : [];

		foreach ( $cleaned_urls as $url => $cleared ) {
			if ( ! $cleared ) {
				$error[ $url ] = __( 'No cache found for this URL, or a file permission issue prevented cache clearing.', 'lionboost' );
			}
		}

		return [
			'success' => empty( $error ),
			'error'   => $error,
		];
	}
}
