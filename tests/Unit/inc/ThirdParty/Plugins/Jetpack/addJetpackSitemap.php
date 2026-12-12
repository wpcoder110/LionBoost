<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Jetpack;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\Jetpack;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Jetpack::add_jetpack_sitemap
 * @group Jetpack
 * @group ThirdParty
 */
class Test_AddJetpackSitemap extends TestCase
{
	protected $option;
	protected $subscriber;

	protected function setUp(): void
	{
		parent::setUp();
		$this->option = Mockery::mock(Options_Data::class);
		$this->subscriber = new Jetpack($this->option);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		Functions\expect('jetpack_sitemap_uri')->andReturn($config['jetpack_sitemap']);
		$this->assertSame($expected, $this->subscriber->add_jetpack_sitemap($config['sitemaps']));
	}
}
