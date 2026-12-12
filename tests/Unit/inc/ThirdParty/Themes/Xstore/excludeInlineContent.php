<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Xstore;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Xstore;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Xstore::exclude_inline_content
 * @group ThirdParty
 */
class Test_ExcludeInlineContent extends TestCase {
	protected $subscriber;

	protected function setUp(): void
	{
		parent::setUp();
		$this->subscriber = new Xstore();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {

		$this->assertSame($expected, $this->subscriber->exclude_inline_content($config['excluded']));
	}
}
