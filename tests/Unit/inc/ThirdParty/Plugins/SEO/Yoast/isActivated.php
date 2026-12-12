<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\SEO\Yoast;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\SEO\Yoast;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SEO\Yoast::is_activated
 *
 * @group Yoast
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests Yoast::is_activated() against the presence/absence of WPSEO_VERSION.
	 *
	 * Note: is_activated() extracts only the presence sub-expression from the
	 * untouched private is_sitemap_enabled() (which also checks the
	 * wpseo_xml/enablexmlsitemap option) — that business-logic branch stays
	 * untested here since it isn't reachable from is_activated().
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['wpseo_version'] ) {
			$this->constants['WPSEO_VERSION'] = $config['wpseo_version'];
		}

		$this->assertSame( $expected, Yoast::is_activated() );
	}
}
