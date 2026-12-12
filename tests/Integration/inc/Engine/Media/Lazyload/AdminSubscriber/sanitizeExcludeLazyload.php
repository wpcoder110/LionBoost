<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\Lazyload\AdminSubscriber;

use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Admin\Settings\Settings;
use LionBoost\Engine\Media\Lazyload\AdminSubscriber;
use LionBoost\Tests\Integration\TestCase;
use Mockery;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\AdminSubscriber::sanitize_exclude_lazyload
 *
 * @group AdminOnly
 * @group Media
 * @group Lazyload
 */
class Test_SanitizeExcludeLazyload extends TestCase {
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_input_sanitize', 'sanitize_exclude_lazyload' );
	}

	public function tear_down() {
		parent::tear_down();

		$this->restoreWpHook( 'lionboost_input_sanitize' );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $input, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_input_sanitize', $input, new Settings( Mockery::mock( Options_Data::class ) ) )
		);
	}
}
