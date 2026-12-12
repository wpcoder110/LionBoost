<?php

namespace LionBoost\Tests;

use Brain\Monkey\Functions;

trait StubTrait {
	protected $abspath = 'vfs://public/';
	protected $is_running_vfs = true;
	protected $mock_lionboost_get_constant = true;
	protected $just_return_path = false;
	protected $wp_cache_constant = false;
	protected $wp_content_dir = 'vfs://public/wp-content';
	protected $script_debug = false;
	protected $lionboost_version;
	protected $lionboost_debug = false;
	protected $lionboost_advanced_cache = true;
	protected $disable_wp_cron = false;
	protected $donotlionboostoptimize = null;
	protected $white_label = false;
	protected $white_label_footprint = null;
	protected $plugin_name = 'LionBoost';
	protected $constants = [];
	protected $dontasynccss = false;
	protected $rest_request = false;

	protected function resetStubProperties() {
		$defaults = [
			'abspath'                  => 'vfs://public/',
			'disable_wp_cron'          => false,
			'mock_lionboost_get_constant' => true,
			'wp_cache_constant'        => false,
			'wp_content_dir'           => 'vfs://public/wp-content',
			'script_debug'             => false,
			'lionboost_version'           => null,
			'lionboost_debug'          => false,
			'lionboost_advanced_cache' => true,
			'donotlionboostoptimize'      => null,
			'dontasynccss'             => false,
			'rest_request'             => false,
			'white_label'              => false,
			'white_label_footprint'    => null,
			'constants'                => [],
		];

		foreach ( $defaults as $property => $value ) {
			$this->$property = $value;
		}
	}

	protected function stubLionBoostGetConstant() {
		if ( ! $this->mock_lionboost_get_constant ) {
			return;
		}

		Functions\when( 'lionboost_get_constant' )->alias(
			function ( $constant_name, $default = null ) {
				return $this->getConstant( $constant_name, $default );
			}
		);
	}

	protected function stubLionBoostHasConstant() {
		if ( ! $this->mock_lionboost_get_constant ) {
			return;
		}

		Functions\when( 'lionboost_has_constant' )->alias(
			function ( $constant_name ) {
				return array_key_exists( $constant_name, $this->constants ) || defined( $constant_name );
			}
		);
	}

	protected function getConstant( $constant_name, $default = null ) {
		switch ( $constant_name ) {
			case 'ABSPATH':
				return $this->abspath;

			case 'DISABLE_WP_CRON':
				return $this->disable_wp_cron;

			case 'DONOTLIONBOOSTOPTIMIZE' :
				return $this->donotlionboostoptimize;

			case 'FS_CHMOD_DIR':
				return 0777;

			case 'FS_CHMOD_FILE':
				return 0666;

			case 'SCRIPT_DEBUG':
				return $this->script_debug;

			case 'REST_REQUEST':
				return $this->rest_request;

			case 'WP_CACHE':
				return $this->wp_cache_constant;

			case 'WP_CONTENT_DIR':
				return $this->wp_content_dir;

			case 'LIONBOOST_ADVANCED_CACHE':
				return $this->lionboost_advanced_cache;

			case 'LIONBOOST_PLUGIN_NAME':
				return 'LionBoost';
			case 'LIONBOOST_WEB_MAIN':
				return 'https://lionboost.me/';

			case 'LIONBOOST_ASSETS_JS_URL':
				return 'http://example.org/wp-content/plugins/lionboost/assets/js/';

			case 'LIONBOOST_ASSETS_IMG_URL' :
				return 'http://example.org/wp-content/plugins/lionboost/assets/img/';

			case 'LIONBOOST_CACHE_PATH':
				return "{$this->wp_content_dir}/cache/lionboost/";

			case 'LIONBOOST_CONFIG_PATH':
				return "{$this->wp_content_dir}/lionboost-config/";

			case 'LIONBOOST_CRITICAL_CSS_PATH':
				return "{$this->wp_content_dir}/cache/critical-css/";

			case 'LIONBOOST_USED_CSS_PATH':
				return "{$this->wp_content_dir}/cache/used-css/";

			case 'LIONBOOST_DEBUG':
				return $this->lionboost_debug;

			case 'LIONBOOST_INC_PATH':
				return "{$this->wp_content_dir}/plugins/lionboost/inc/";

			case 'LIONBOOST_MINIFY_CACHE_PATH':
				return "{$this->wp_content_dir}/cache/min/";

			case 'LIONBOOST_MINIFY_CACHE_URL':
				return 'http://example.org/wp-content/cache/min/';

			case 'LIONBOOST_CACHE_BUSTING_PATH':
				return "{$this->wp_content_dir}/cache/busting/";

			case 'LIONBOOST_PATH':
				return "{$this->wp_content_dir}/plugins/lionboost/";

			case 'LIONBOOST_PHP_VERSION':
				return '5.6';

			case 'LIONBOOST_RUNNING_VFS':
				return $this->is_running_vfs;

			case 'LIONBOOST_SLUG':
				return 'lionboost_settings';

			case 'LIONBOOST_VENDORS_PATH':
				return "{$this->wp_content_dir}/plugins/lionboost/inc/vendors/";

			case 'LIONBOOST_VERSION':
				if ( ! empty( $this->lionboost_version ) ) {
					return $this->lionboost_version;
				}

			case 'LIONBOOST_WHITE_LABEL_ACCOUNT':
				return $this->white_label;

			case 'LIONBOOST_WHITE_LABEL_FOOTPRINT':
				return $this->white_label_footprint;

			case 'LIONBOOST_PLUGIN_NAME':
				return $this->plugin_name;

			default:
				if ( isset( $this->constants[ $constant_name ] ) ) {
					return $this->constants[ $constant_name ];
				}

				if ( ! lionboost_has_constant( $constant_name ) ) {
					return $default;
				}

				return constant( $constant_name );
		}
	}

	protected function stubWpNormalizePath() {
		// wp_normalize_path() uses wp_is_stream() to keep stream wrappers (e.g. vfs://) intact.
		$this->stubWpIsStream();

		// Mirrors WordPress core's wp_normalize_path(), minus its static cache.
		Functions\when( 'wp_normalize_path' )->alias(
			function ( $path ) {
				if ( true === $this->just_return_path ) {
					return $path;
				}

				$path    = (string) $path;
				$wrapper = '';

				if ( wp_is_stream( $path ) ) {
					list( $wrapper, $path ) = explode( '://', $path, 2 );

					$wrapper .= '://';
				}

				$path = str_replace( '\\', '/', $path );
				$path = (string) preg_replace( '|(?<=.)/+|', '/', $path );

				if ( ':' === substr( $path, 1, 1 ) ) {
					$path = ucfirst( $path );
				}

				return $wrapper . $path;
			}
		);
	}

	protected function stubWpIsStream() {
		// Mirrors WordPress core's wp_is_stream().
		Functions\when( 'wp_is_stream' )->alias(
			function ( $path ) {
				$scheme_separator = strpos( $path, '://' );

				if ( false === $scheme_separator ) {
					return false;
				}

				$stream = substr( $path, 0, $scheme_separator );

				return in_array( $stream, stream_get_wrappers(), true );
			}
		);
	}

	protected function stubGetLionBoostParseUrl( $url = '' ) {
		if ( empty( $url ) ) {
			Functions\when( 'get_lionboost_parse_url' )
				->alias(
					function ( $url ) {
						return $this->get_lionboost_parse_url( $url );
					}
				);
		} else {
			Functions\expect( 'get_lionboost_parse_url' )
				->once()
				->with( $url )
				->andReturnUsing(
					function ( $url ) {
						return $this->get_lionboost_parse_url( $url );
					}
				);
		}
	}

	protected function get_lionboost_parse_url( $url ) {
		$parsed = parse_url( $url );

		$host     = isset( $parsed['host'] ) ? strtolower( urldecode( $parsed['host'] ) ) : '';
		$path     = isset( $parsed['path'] ) ? urldecode( $parsed['path'] ) : '';
		$scheme   = isset( $parsed['scheme'] ) ? urldecode( $parsed['scheme'] ) : '';
		$query    = isset( $parsed['query'] ) ? urldecode( $parsed['query'] ) : '';
		$fragment = isset( $parsed['fragment'] ) ? urldecode( $parsed['fragment'] ) : '';

		return [
			'host'     => $host,
			'path'     => $path,
			'scheme'   => $scheme,
			'query'    => $query,
			'fragment' => $fragment,
		];
	}

	protected function stubWpParseUrl() {
		Functions\when( 'wp_parse_url' )->alias(
			function ( $url, $component = - 1 ) {
				return parse_url( $url, $component );
			}
		);
	}

	protected function stubLionBoostRealpath() {
		Functions\when( 'lionboost_realpath' )->alias(
			function ( $file ) {
				$wrapper = null;
				$path    = [];

				if ( false !== strpos( $file, '://' ) ) {
					list( $wrapper, $file ) = explode( '://', $file, 2 );
				}

				foreach ( explode( '/', $file ) as $part ) {
					if ( '' === $part || '.' === $part ) {
						continue;
					}

					if ( '..' !== $part ) {
						array_push( $path, $part );
					} elseif ( count( $path ) > 0 ) {
						array_pop( $path );
					}
				}

				$file = join( '/', $path );

				// Put the wrapper back on the target.
				if ( $wrapper !== null ) {
					return $wrapper . '://' . $file;
				}

				return $file;
			}
		);
	}

	protected function stubfillWpBasename() {
		Functions\when( 'wp_basename' )->alias(
			function ( $path, $suffix = '' ) {
				return urldecode( basename( str_replace( [ '%2F', '%5C' ], '/', urlencode( $path ) ), $suffix ) );
			}
		);
	}
}
