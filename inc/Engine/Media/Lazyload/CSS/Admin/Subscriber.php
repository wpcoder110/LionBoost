<?php
declare(strict_types=1);

namespace LionBoost\Engine\Media\Lazyload\CSS\Admin;

use LionBoost\Engine\Common\Cache\CacheInterface;
use LionBoost\Event_Management\Subscriber_Interface;

class Subscriber implements Subscriber_Interface {

	/**
	 * Cache instance.
	 *
	 * @var CacheInterface
	 */
	protected $cache;

	/**
	 * Instantiate class.
	 *
	 * @param CacheInterface $cache Cache instance.
	 */
	public function __construct( CacheInterface $cache ) {
		$this->cache = $cache;
	}

	/**
	 * Returns an array of events that this subscriber wants to listen to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [
			'lionboost_meta_boxes_fields'       => [ 'add_meta_box', 8 ],
			'admin_notices'                  => 'maybe_add_error_notice',
			'lionboost_safe_mode_reset_options' => 'add_option_safemode',
		];
	}

	/**
	 * Add the field to the LionBoost metabox on the post edit page.
	 *
	 * @param string[] $fields Metaboxes fields.
	 *
	 * @return string[]
	 */
	public function add_meta_box( array $fields ) {
		$fields['lazyload_css_bg_img'] = __( 'LazyLoad CSS backgrounds', 'lionboost' );
		return $fields;
	}

	/**
	 * Maybe display the error notice.
	 *
	 * @return void
	 */
	public function maybe_add_error_notice() {
		if ( ! current_user_can( 'lionboost_manage_options' ) || $this->cache->is_accessible() ) {
			return;
		}

		lionboost_notice_html(
			[
				'status'      => 'error',
				'dismissible' => '',
				'message'     => lionboost_notice_writing_permissions( $this->cache->get_root_path() ),
			]
			);
	}

	/**
	 * Add option to safe mode.
	 *
	 * @param array $options Safe mode options.
	 *
	 * @return array
	 */
	public function add_option_safemode( array $options ) {
		$options['lazyload_css_bg_img'] = 0;
		return $options;
	}

}
