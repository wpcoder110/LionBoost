<?php

namespace LionBoost\Tests\Unit\inc\admin;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering ::lionboost_first_install
 * @group admin
 * @group upgrade
 * @group AdminOnly
 */
class Test_LionBoostFirstInstall extends TestCase {

	protected $mock_lionboost_get_constant = false;

	public function setUp() : void {
		parent::setUp();

		require_once LIONBOOST_PLUGIN_ROOT . 'inc/admin/upgrader.php';
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldAddOption( $expected ) {
		$uniqids = [
			'secret_cache_key' => $expected['unit']['secret_cache_key'],
			'minify_css_key'   => $expected['unit']['minify_css_key'],
			'minify_js_key'    => $expected['unit']['minify_js_key'],
		];

		Functions\expect( 'create_lionboost_uniqid' )
			->times( 3 )
			->andReturnValues( array_values( $uniqids ) );
		Functions\expect( 'lionboost_get_constant' )
			->with( 'LIONBOOST_SLUG' )
			->andReturn( 'lionboost_settings' );
		Functions\expect( 'add_option' )
			->once()
			->with( 'lionboost_settings', $expected['unit'] );
		Functions\expect( 'lionboost_dismiss_box' )
			->once()
			->with( 'lionboost_warning_plugin_modification' );

		lionboost_first_install();

		$this->assertSame( 1, Filters\applied( 'lionboost_first_install_options' ) );
	}
}
