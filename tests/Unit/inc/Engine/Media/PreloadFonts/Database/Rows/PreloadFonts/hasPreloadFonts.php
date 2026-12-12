<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\PreloadFonts\Database\Rows\PreloadFonts;

use LionBoost\Engine\Media\PreloadFonts\Database\Rows\PreloadFonts;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\PreloadFonts\Database\Rows\PreloadFonts::has_preload_fonts
 *
 * @group  Preload
 * @group  PreloadFonts
 */
class Test_HasPreloadFonts extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testHasPreloadFonts($config, $expected) {
		$preloadFonts = new PreloadFonts((object) $config);
		$this->assertSame($expected, $preloadFonts->has_preload_fonts());
	}
}
