<?php
declare(strict_types=1);

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\SEO\RankMathSEO;

use RankMath\Sitemap\Router;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SEO\RankMathSEO::add_sitemap
 *
 * @group RankMathSEO
 * @group ThirdParty
 */
class TestLionBoostSitemap extends TestCase {
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_sitemap_preload_list', 'add_sitemap', 15 );
	}

	public function tear_down() {
		$this->restoreWpHook( 'lionboost_sitemap_preload_list' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		Router::$sitemap = $config['sitemap'];

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_sitemap_preload_list', $config['sitemaps'] )
		);
	}
}
