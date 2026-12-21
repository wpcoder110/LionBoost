<?php

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Deactivation\DeactivationIntent;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Engine\Admin\Deactivation\DeactivationIntent;

/**
 * Test class covering \LionBoost\Engine\Admin\Deactivation\DeactivationIntent::insert_deactivation_intent_form
 * @group  DeactivationIntent
 */
class Test_InsertDeactivationIntentForm extends TestCase {
	private $deactivation;
	private $options;
	private $options_api;

	protected function set_up() {
		parent::set_up();

		$this->options_api  = Mockery::mock( 'LionBoost\Admin\Options' );
		$this->options      = Mockery::mock( 'LionBoost\Admin\Options_Data' );
		$this->deactivation = Mockery::mock(
			DeactivationIntent::class . '[display_template]',
			[
				'views/deactivation-intent',
				$this->options_api,
				$this->options
			]
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		Functions\when( 'get_option' )->justReturn( $config['option'] );
		Functions\when( 'get_transient' )->justReturn( $config['transient'] );
		Functions\when( 'admin_url' )->alias( function( $path ) {
			return 'http://example.org/wp-admin/' . $path;
		} );

		if ( ! $expected ) {
			$this->deactivation->shouldReceive( 'display_template' )
				->never();
		} else {
			$this->deactivation->shouldReceive( 'display_template' )
				->once()
				->with(
					'form',
					[
						'form_action' => 'http://example.org/wp-admin/admin-post.php?action=lionboost_deactivation',
					]
				)
				->andReturn( '' );
			$this->expectOutputString( '' );
		}

		$this->deactivation->insert_deactivation_intent_form();
	}
}
