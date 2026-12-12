<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\SEO\RankMathSEO;

use RankMath\Sitemap\Router;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\SEO\RankMathSEO;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SEO\RankMathSEO::add_sitemap
 *
 * @group RankMathSEO
 * @group ThirdParty
 */
class Test_LionBoostSitemap extends TestCase {
	protected $option;
	protected $subscriber;

	protected function setUp(): void {
		parent::setUp();

		$this->subscriber = new RankMathSEO();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		Router::$sitemap = $config['sitemap'];

		$this->assertSame(
			$expected,
			$this->subscriber->add_sitemap( $config['sitemaps'] )
		);
	}
}
