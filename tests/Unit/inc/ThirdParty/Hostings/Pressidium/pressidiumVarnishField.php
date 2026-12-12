<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Pressidium;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Pressidium;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Pressidium::pressidium_varnish_field
 *
 */
class Test_pressidiumVarnishField extends TestCase {

	/**
	 * @var Pressidium
	 */
	protected $subscriber;

	public function set_up()
	{
		parent::set_up();
		$this->subscriber = new Pressidium();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected )
	{
		$this->stubTranslationFunctions();
		$this->assertSame($expected, $this->subscriber->pressidium_varnish_field($config));
	}
}
