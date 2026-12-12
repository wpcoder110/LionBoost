<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Themes\Divi;

use LionBoost\Tests\Integration\WPThemeTestcase;
use LionBoost\ThirdParty\Themes\Divi;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Divi::disable_image_dimensions_height_percentage
 *
 * @group Themes
 */
class Test_DisableImageDimensionsHeightPercentage extends WPThemeTestcase {
	protected $path_to_test_data = '/inc/ThirdParty/Themes/Divi/Integration/disableImageDimensionsHeightPercentage.php';

	private $container;
	private $event;
	private $subscriber;

	public function set_up() {
		parent::set_up();

		$this->container = apply_filters( 'lionboost_container', '' );
		$this->event = $this->container->get( 'event_manager' );

		$this->unregisterAllCallbacksExcept( 'lionboost_buffer', 'specify_image_dimensions', 17 );

		add_filter( 'lionboost_specify_image_dimensions', '__return_true' );
		add_filter( 'lionboost_disable_meta_generator', '__return_true' );

		self::installAtfTable();
		self::installLrcTable();
		self::installPreloadFontsTable();
		self::installPreconnectExternalDomainsTable();
	}

	public function tear_down() {
		self::uninstallAtfTable();
		self::uninstallLrcTable();
		self::uninstallPreloadFontsTable();
		self::uninstallPreconnectDomainsTable();

		$this->event->remove_subscriber( $this->subscriber );

		$this->restoreWpHook( 'lionboost_buffer' );

		remove_filter( 'lionboost_specify_image_dimensions', '__return_true' );
		unset( $GLOBALS['wp'] );
		remove_filter( 'lionboost_disable_meta_generator', '__return_true' );

		parent::tear_down();
	}

	/**
	 * @dataProvider ProviderTestData
	 */
	public function testRemovesCorrectImagesFromAddDimensionsArray( $config, $expected, $html ) {
		$options     = $this->container->get( 'options' );
		$options_api = $this->container->get( 'options_api' );
		$delayjs_html = $this->container->get( 'delay_js_html' );
		$used_css = $this->container->get( 'rucss_used_css_controller' );
		$options_api->set( 'settings', [] );
		$this->subscriber = new Divi( $options_api, $options, $delayjs_html, $used_css );

		$this->event->add_subscriber( $this->subscriber );

		$GLOBALS['wp'] = (object) [
			'query_vars' => [],
			'request'    => 'http://example.org'
		];

		if ( ! $config['is-child'] ) {
			$this->set_theme( $config['stylesheet'], $config['theme-name'] );
		} else {
			$this->set_theme( $config['is-child'], $config['parent-name'] )
				->set_child_theme( $config['stylesheet'], $config['theme-name'], $config['is-child'] );
		}

		switch_theme( $config['stylesheet'] );

		$this->assertSame(
			$this->format_the_html( $html['expected'] ),
			$this->format_the_html( apply_filters( 'lionboost_buffer', $html['original'] ) )
		);
	}
}
