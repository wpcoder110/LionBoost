<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\SEO\RankMathSEO;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\SEO\RankMathSEO;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SEO\RankMathSEO::is_activated
 *
 * @group RankMathSEO
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests RankMathSEO::is_activated() against the presence/absence of RANK_MATH_FILE.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['rank_math_file'] ) {
			$this->constants['RANK_MATH_FILE'] = $config['rank_math_file'];
		}

		$this->assertSame( $expected, RankMathSEO::is_activated() );
	}
}
