<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Optimization\RocketLazyLoad;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\Optimization\RocketLazyLoad;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\Optimization\RocketLazyLoad::exclude_lionboost_lazyload_script
 */
class Test_ExcludeRocketLazyLoadScript extends TestCase {
	protected $subscriber;

	protected function setUp(): void
	{
		parent::setUp();
		$this->subscriber = new RocketLazyLoad();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $excluded, $expected ) {
		$this->assertSame( $expected, $this->subscriber->exclude_lionboost_lazyload_script( $excluded ) );
	}
}
