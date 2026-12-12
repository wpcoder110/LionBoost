<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\ConvertPlug;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\ConvertPlug;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\ConvertPlug::excluded_from_rucss
 * @group ConvertPlug
 * @group ThirdParty
 */
class Test_ExcludedFromRucss extends TestCase {
	protected $subscriber;

	protected function setUp(): void
	{
		parent::setUp();
		$this->subscriber = new ConvertPlug();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {

		$this->assertSame($expected, $this->subscriber->excluded_from_rucss($config['excluded']));
	}
}
