<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\SEO\AllInOneSEOPack;

use Brain\Monkey\Functions;
use LionBoost\Tests\Integration\IsolateHookTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering  \LionBoost\ThirdParty\Plugins\SEO\AllInOneSEOPack::add_all_in_one_seo_sitemap
 * @group   AllInOneSeoPack
 */
class Test_AddAllInOneSeoSitemap extends TestCase
{
	use IsolateHookTrait;

	protected $aioseop_options;
	private $aioseo;

	public function setUp(): void
	{
		parent::setUp();
		add_filter('pre_option_aioseop_options', [$this, 'aioseop_options']);
		$this->unregisterAllCallbacksExcept('lionboost_sitemap_preload_list', 'add_all_in_one_seo_sitemap', 15);
	}

	public function tearDown(): void
	{
		$this->restoreWpHook('lionboost_sitemap_preload_list');
		remove_filter('pre_option_aioseop_options', [$this, 'aioseop_options']);
		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		$this->aioseop_options = $config['options'];
		if($config['version'] === 4) {
			$this->aioseo = (object) [
				'options' => (object) [
					'sitemap' => (object) [
						'general' => (object) [
							'enable' => $config['aioseo_enabled']
						]
					]
				]
			];
			Functions\when('aioseo')->justReturn($this->aioseo);
		}
		$this->assertSame($expected, apply_filters('lionboost_sitemap_preload_list', $config['sitemaps']));
	}

	public function aioseop_options() {
		return $this->aioseop_options;
	}
}
