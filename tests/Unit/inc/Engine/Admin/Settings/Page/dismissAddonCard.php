<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Settings\Page;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Admin\Database\Optimization;
use LionBoost\Engine\Admin\Settings\{Page, Render, Settings};
use LionBoost\Engine\Optimization\DelayJS\Admin\SiteList;
use LionBoost\Tests\Unit\TestCase;

/**
 * @covers \LionBoost\Engine\Admin\Settings\Page::dismiss_addon_card
 *
 * @group SettingsPage
 */
class TestDismissAddonCard extends TestCase {
	private $page;
	private $render;

	protected function setUp(): void {
		parent::setUp();

		$this->render = Mockery::mock( Render::class );

		$this->page = new Page(
			[
				'slug'       => 'lionboost',
				'title'      => 'LionBoost',
				'capability' => 'lionboost_manage_options',
			],
			Mockery::mock( Settings::class ),
			$this->render,
			Mockery::mock( Beacon::class ),
			Mockery::mock( Optimization::class ),
			Mockery::mock( SiteList::class ),
			'vfs://public/wp-content/plugins/lionboost/views',
			Mockery::mock( Options_Data::class )
		);

		Functions\when( 'check_ajax_referer' )->justReturn( true );
		Functions\when( 'sanitize_key' )->alias( 'strtolower' );
		Functions\when( 'wp_unslash' )->returnArg();
	}

	protected function tearDown(): void {
		unset( $_POST['card_id'] );

		parent::tearDown();
	}

	public function testShouldBailWhenUserCannotManageOptions() {
		$_POST['card_id'] = 'imagify';

		Functions\when( 'current_user_can' )->justReturn( false );
		Functions\expect( 'wp_send_json_error' )->once();
		Functions\expect( 'lionboost_dismiss_box' )->never();
		Functions\expect( 'wp_send_json_success' )->never();

		$this->page->dismiss_addon_card();
	}

	/**
	 * @dataProvider provideInvalidIds
	 */
	public function testShouldBailWhenTheCardIdIsInvalid( $id ) {
		if ( null !== $id ) {
			$_POST['card_id'] = $id;
		}

		Functions\when( 'current_user_can' )->justReturn( true );
		Functions\expect( 'wp_send_json_error' )->once();
		Functions\expect( 'lionboost_dismiss_box' )->never();
		Functions\expect( 'wp_send_json_success' )->never();

		$this->page->dismiss_addon_card();
	}

	public function provideInvalidIds() {
		return [
			'missing'  => [ null ],
			'empty'    => [ '' ],
			'too long' => [ str_repeat( 'a', 41 ) ],
		];
	}

	/**
	 * @dataProvider provideDismissalStates
	 */
	public function testShouldDismissTheCard( $card_id ) {
		$_POST['card_id'] = $card_id;

		Functions\when( 'current_user_can' )->justReturn( true );
		$this->render->shouldReceive( 'get_addon_card_box_key' )
			->once()
			->with( strtolower( $card_id ) )
			->andReturn( 'lionboost_addon_card_x' );
		Functions\expect( 'lionboost_dismiss_box' )->once()->with( 'lionboost_addon_card_x' );
		Functions\expect( 'wp_send_json_success' )->once();
		Functions\expect( 'wp_send_json_error' )->never();

		$this->page->dismiss_addon_card();
	}

	public function provideDismissalStates() {
		return [
			'mixed case' => [ 'SomeCard' ],
			'lower case' => [ 'other' ],
		];
	}
}
