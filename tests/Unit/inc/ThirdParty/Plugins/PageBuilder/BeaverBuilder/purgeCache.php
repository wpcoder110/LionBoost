<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\PageBuilder\BeaverBuilder;

use Brain\Monkey\Functions;
use WPMedia\PHPUnit\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\PageBuilder\BeaverBuilder;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\PageBuilder\BeaverBuilder::purge_cache
 * @group BeaverBuilder
 * @group ThirdParty
 */
class Test_PurgeCache extends TestCase {
	private $beaver;

	public function setUp() : void {
		parent::setUp();

		$this->beaver = new BeaverBuilder();
	}

	public function testShouldCleanLionBoostCacheDirectories() {
		Functions\expect( 'lionboost_clean_domain' )
			->once();
		Functions\expect( 'lionboost_clean_minify' )
			->once();

		$this->beaver->purge_cache();
	}
}
