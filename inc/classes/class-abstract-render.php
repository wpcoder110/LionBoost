<?php
namespace LionBoost;

use LionBoost\Interfaces\Render_Interface;

/**
 * Handle rendering of HTML content created by LionBoost.
 *
 * @since 3.0
 */
abstract class Abstract_Render implements Render_Interface {
	/**
	 * Path to the templates
	 *
	 * @since 3.0
	 *
	 * @var string
	 */
	private $template_path;

	/**
	 * Constructor
	 *
	 * @since 3.0
	 *
	 * @param string $template_path Path to the templates.
	 */
	public function __construct( $template_path ) {
		$this->template_path = $template_path;
	}

	/**
	 * Renders the given template if it's readable.
	 *
	 * @since 3.0
	 *
	 * @param string $template Template slug.
	 * @param array  $data     Data to pass to the template.
	 */
	public function generate( $template, $data = [] ) {
		ob_start();
		$this->display_template( $template, $data );
		return trim( ob_get_clean() );
	}

	/** Include only local PHP views. Each field is escaped in its own output context. */
	public function display_template( $template, $data = [] ) {
		if ( ! is_string( $template ) || ! preg_match( '#^[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*$#D', $template ) ) {
			return;
		}
		$template_path = $this->get_template_path( $template );
		if ( lionboost_direct_filesystem()->is_readable( $template_path ) ) {
			include $template_path;
		}
	}

	/** Print only supported HTML attributes, with values escaped at the point of use. */
	public function print_attributes( $attributes ) {
		if ( ! is_array( $attributes ) ) {
			return;
		}
		foreach ( $attributes as $name => $value ) {
			if ( ! is_scalar( $value ) || false === $value || ! preg_match( '/^(?:class|title|role|name|value|type|target|rel|placeholder|autocomplete|min|max|step|maxlength|tabindex|disabled|readonly|required|multiple|hidden|(?:aria|data)-[a-z0-9_-]+)$/D', $name ) ) {
				continue;
			}
			if ( in_array( $name, [ 'disabled', 'readonly', 'required', 'multiple', 'hidden' ], true ) ) {
				if ( $value ) {
					echo ' ' . esc_attr( $name );
				}
				continue;
			}
			printf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
		}
	}

	/**
	 * Returns the path a specific template.
	 *
	 * @since 3.0
	 *
	 * @param string $path Relative path to the template.
	 * @return string
	 */
	private function get_template_path( $path ) {
		return $this->template_path . '/' . $path . '.php';
	}

	/**
	 * Displays the button template.
	 *
	 * @since 3.0
	 *
	 * @param string $type   Type of button (can be button or link).
	 * @param string $action Action to be performed.
	 * @param array  $args   Optional array of arguments to populate the button attributes.
	 * @return void
	 */
	public function render_action_button( $type, $action, $args = [] ) {
		$default = [
			'label'      => '',
			'action'     => '',
			'url'        => '',
			'parameter'  => '',
			'attributes' => [],
			'tooltip'    => '',
			'icon'       => [
				'data'   => '',
				'before' => true,
			],
		];

		$args         = wp_parse_args( $args, $default );
		$args['icon'] = wp_parse_args( $args['icon'], $default['icon'] );

		if ( 'link' !== $type ) {
			$args['action'] = $action;
			$this->display_template( 'buttons/button', $args );
			return;
		}

		switch ( $action ) {
			case 'ask_support':
			case 'view_account':
				$args['url'] = lionboost_get_external_url(
					'ask_support' === $action ? 'support' : 'account',
					[
						'utm_source' => 'wp_plugin',
						'utm_medium' => 'lionboost',
					]
				);
				break;
			case 'purge_cache':
			case 'preload':
			case 'lionboost_purge_cloudflare':
			case 'lionboost_purge_sucuri':
			case 'lionboost_export':
				$referer = '';

				if ( ! empty( $_SERVER['REQUEST_URI'] ) ) {
					$referer = filter_var( wp_unslash( $_SERVER['REQUEST_URI'] ), FILTER_SANITIZE_URL );
					$referer = '&_wp_http_referer=' . rawurlencode( remove_query_arg( 'fl_builder', $referer ) );
				}

				$url = admin_url( 'admin-post.php?action=' . $action );

				$url .= $referer;

				if ( ! empty( $args['parameters'] ) ) {
					$url = add_query_arg( $args['parameters'], $url );
				}

				if ( 'purge_cache' === $action ) {
					$action .= '_all';
				}

				$args['url'] = wp_nonce_url( $url, $action );
				break;
			case 'documentation':
				$args['url'] = get_lionboost_documentation_url();
				break;
		}

		$this->display_template( 'buttons/link', $args );
	}

	/**
	 * Displays a partial template.
	 *
	 * @since 3.0
	 *
	 * @param string $part Partial template name.
	 */
	public function render_part( $part ) {
		$this->display_template( 'partials/' . $part );
	}

	/**
	 * Displays or returns a partial template with provided data.
	 *
	 * @since 3.20
	 *
	 * @param string $part             Partial template name (relative to 'partials/').
	 * @param mixed  $data             Data to pass to the template.
	 * @param bool   $return_template  Optional. Whether to return the template as a string instead of echoing it. Default false.
	 *
	 * @return void|string Returns the template string if $return_template is true, otherwise echoes the template.
	 */
	public function render_parts_with_data( string $part, $data, $return_template = false ) {
		if ( $return_template ) {
			return $this->generate( 'partials/' . $part, $data );
		}

		$this->display_template( 'partials/' . $part, $data );
	}
}
