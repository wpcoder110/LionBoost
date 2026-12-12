<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\Pressidium;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Pressidium::pressidium_varnish_field
 * @group Pressidium
 */
class Test_pressidiumVarnishField extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected )
	{
		$this->assertSame($expected, apply_filters('lionboost_varnish_field_settings', $config));
	}
}
