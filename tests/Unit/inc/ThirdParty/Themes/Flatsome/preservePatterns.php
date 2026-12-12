<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Flatsome;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Flatsome;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Flatsome::preserve_patterns
 * @group ThirdParty
 */
class Test_PreservePatterns extends TestCase {
	protected $flatsome;

	protected function setUp(): void
	{
		parent::setUp();
		$this->flatsome = new Flatsome();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {

		$this->assertSame( $expected, $this->flatsome->preserve_patterns( $config['excluded'] ) );
	}
}
