<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\SEO\SEOPress;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\SEO\SEOPress;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SEO\SEOPress::add_seopress_sitemap
 *
 * @group  SEOPress
 * @group  ThirdParty
 */
class Test_AddSeopressSitemap extends TestCase
{
	protected $option;

	protected $subscriber;

	protected function setUp(): void
	{
		parent::setUp();
		$this->option = Mockery::mock(Options_Data::class);
		$this->subscriber = new SEOPress($this->option);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		$this->configureAddSitemap($config);
		$this->assertSame($expected, $this->subscriber->add_seopress_sitemap($config['sitemaps']));
	}

	protected function configureAddSitemap($config) {
		Functions\expect('get_home_url')->andReturn($config['home_url']);
	}
}
