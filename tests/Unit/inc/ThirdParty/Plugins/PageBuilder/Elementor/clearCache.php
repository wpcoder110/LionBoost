<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\PageBuilder\Elementor;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\PageBuilder\Elementor;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\PageBuilder\Elementor::clear_cache
 * @group Elementor
 * @group ThirdParty
 */
class Test_ClearCache extends TestCase {
	private $elementor;

	public function setUp() : void {
		parent::setUp();

		$this->elementor = new Elementor( Mockery::mock( Options_Data::class ), null, Mockery::mock( HTML::class ) );
	}

	public function testShouldDoNothingWhenNotExternal() {
		Functions\when( 'get_option' )->justReturn( 'internal' );

		Functions\expect( 'lionboost_clean_domain' )
			->never();
		Functions\expect( 'lionboost_clean_minify' )
			->never();

		$this->elementor->clear_cache();
	}

	public function testShouldCleanLionBoostCacheDirectories() {
		Functions\when( 'get_option' )->justReturn( 'external' );

		Functions\expect( 'lionboost_clean_domain' )
			->once();
		Functions\expect( 'lionboost_clean_minify' )
			->once()
			->with( 'css' );

		$this->elementor->clear_cache();
	}
}
