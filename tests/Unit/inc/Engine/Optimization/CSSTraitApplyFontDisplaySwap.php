<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization;

use LionBoost\Engine\Optimization\CSSTrait;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\CSSTrait::apply_font_display_swap
 *
 * @group  Optimize
 * @group  CSSTrait
 */
class CSSTraitTest extends TestCase {
	use CSSTrait;

	/**
	 * @dataProvider configTestData
	 */
	public function testApplyFontDisplaySwap( $css, $expected ) {
		$this->assertSame(
			$expected,
			$this->apply_font_display_swap( $css )
		);
	}
}
