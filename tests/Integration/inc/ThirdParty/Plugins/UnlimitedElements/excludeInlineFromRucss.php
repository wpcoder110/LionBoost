<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\UnlimitedElements;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Plugins\UnlimitedElements;

/**
 * Test class covering  \LionBoost\ThirdParty\Plugins\UnlimitedElements::exclude_inline_from_rucss
 * @group   UnlimitedElements
 */
class Test_ExcludeInlineFromRucss extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
        $unlimited_elements = new UnlimitedElements();
		$this->assertSame( $expected, $unlimited_elements->exclude_inline_from_rucss($config['excluded'] ) );
	}

}
