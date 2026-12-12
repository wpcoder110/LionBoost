<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Polygon;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Polygon;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Polygon::add_rucss_content_excluded
 *
 * @group  ThirdParty
 */
class Test_AddRucssContentExcluded extends TestCase
{
	protected $subscriber;

	protected function setUp(): void
	{
		parent::setUp();
		$this->subscriber = new Polygon();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->assertSame($expected, $this->subscriber->add_rucss_content_excluded($config));
	}
}
