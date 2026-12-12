<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Dependencies\Minify\JS;

use LionBoost\Dependencies\Minify\JS;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Dependencies\Minify\JS::minify
 *
 * @group Minify
 * @group MinifyJS
 */
class MinifyTest extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldNotAlterTemplateLiterals( $input, $expected ) {
		$this->assertSame( $expected, ( new JS( $input ) )->minify() );
	}
}
