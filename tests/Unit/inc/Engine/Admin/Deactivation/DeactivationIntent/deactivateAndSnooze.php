<?php

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Deactivation\DeactivationIntent;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Engine\Admin\Deactivation\DeactivationIntent;

/**
 * Test class covering \LionBoost\Engine\Admin\Deactivation\DeactivationIntent::deactivate_and_snooze
 * @group  DeactivationIntent
 */
class Test_DeactivateAndSnooze extends TestCase {
	private $deactivation;
	private $options;
	private $options_api;

	protected function set_up() {
		parent::set_up();

		$this->options_api  = Mockery::mock( 'LionBoost\Admin\Options' );
		$this->options      = Mockery::mock( 'LionBoost\Admin\Options_Data' );
		$this->deactivation = new DeactivationIntent(
			'views/deactivation-intent',
			$this->options_api,
			$this->options
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config ) {
		if ( 0 === $config['snooze'] ) {
			Functions\expect( 'add_option' )
				->with( 'lionboost_hide_deactivation_form', 1 )
				->once();
		} else {
			Functions\expect( 'set_transient' )
				->with( 'lionboost_hide_deactivation_form', $config['snooze'] * 86400 )
				->once();
		}

		if ( ! defined( 'LIONBOOST_FILE' ) ) {
			define( 'LIONBOOST_FILE', '/plugins/lionboost/lionboost.php' );
		}
		Functions\when( 'plugin_basename' )->justReturn( 'lionboost/lionboost.php' );
		Functions\expect( 'deactivate_plugins' )
			->with( 'lionboost/lionboost.php' )
			->once();

		$this->deactivation->deactivate_and_snooze( $config['snooze'] );
	}
}
