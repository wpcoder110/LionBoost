<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\SEO\SEOPress;

use LionBoost\Tests\Integration\IsolateHookTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SEO\SEOPress::add_seopress_sitemap
 *
 * @group  SEOPress
 * @group  ThirdParty
 */
class Test_AddSeopressSitemap extends TestCase
{
	use IsolateHookTrait;


	public function setUp(): void
	{
		parent::setUp();
		$this->unregisterAllCallbacksExcept('lionboost_sitemap_preload_list', 'add_seopress_sitemap', 15);
	}

	public function tearDown(): void
	{
		$this->restoreWpHook('lionboost_sitemap_preload_list');
		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		$this->assertSame($expected, apply_filters('lionboost_sitemap_preload_list', $config['sitemaps']));
	}

}
