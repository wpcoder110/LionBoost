<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\Lazyload\CSS\Admin\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Admin\Subscriber::add_meta_box
 * @group AdminOnly
 */
class Test_AddMetaBox extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->assertArrayHasKey(
			$expected,
			apply_filters('lionboost_meta_boxes_fields', $config['fields'] )
		);
	}
}
