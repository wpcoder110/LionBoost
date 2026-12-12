<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\Lazyload\CSS\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Subscriber::exclude_lionboost_lazyload_excluded_src
 *
 * @group LazyloadCSS
 */
class Test_ExcludeLionBoostLazyloadExcludedSrc extends TestCase {
	protected $config;

	public function set_up() {
		parent::set_up();

		add_filter( 'lionboost_lazyload_excluded_src', [ $this, 'lionboost_lazyload_excluded_src' ] );
	}

	public function tear_down() {
		remove_filter( 'lionboost_lazyload_excluded_src', [ $this, 'lionboost_lazyload_excluded_src' ] );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->config = $config;
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_css_image_lazyload_images_load', $config['excluded'], $config['urls'] )
		);
	}

	public function lionboost_lazyload_excluded_src() {
		return $this->config['excluded_src'];
	}
}
