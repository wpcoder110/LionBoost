<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\CSS\Subscriber;

use Brain\Monkey\Functions;
use Brain\Monkey\Filters;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Subscriber::insert_lazyload_script
 */
class TestInsertLazyloadScript extends TestCase {
	use SubscriberTrait;

	public function set_up() {
		$this->init_subscriber();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config, $expected ) {
		Functions\when('lionboost_get_constant')->alias(function ($name) use ($config) {
			if('LIONBOOST_VERSION' === $name) {
				return $config['LIONBOOST_VERSION'];
			}
			if('LIONBOOST_ASSETS_JS_URL' === $name) {
				return $config['LIONBOOST_ASSETS_JS_URL'];
			}

			if('LIONBOOST_ASSETS_JS_PATH' === $name) {
				return $config['LIONBOOST_ASSETS_JS_PATH'];
			}

			return null;
		});

		$this->context->expects()->is_allowed()->andReturn($config['is_allowed']);

		if($config['is_allowed']) {

			Filters\expectApplied('lionboost_lazyload_threshold')->with(300)->andReturn($config['threshold']);
			Functions\expect('wp_enqueue_script')->with('lionboost_lazyload_css', $config['LIONBOOST_ASSETS_JS_URL'] . 'lazyload-css.js', [], $config['LIONBOOST_VERSION'], true);
			Functions\expect('wp_localize_script')->with('lionboost_lazyload_css', 'lionboost_lazyload_css_data', $expected['data']);
		}

		$this->subscriber->insert_lazyload_script();
	}
}
