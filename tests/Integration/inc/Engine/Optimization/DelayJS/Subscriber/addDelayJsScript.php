<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DelayJS\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DelayJS\Subscriber::enqueue_delay_script
 * @group  Optimize
 * @group  DelayJS
 *
 * @uses   lionboost_get_constant()
 */
class Test_AddDelayJsScript extends TestCase {
	private $delay_js = false;

	protected $js_version;

	public function set_up() {
		$this->unregisterAllCallbacksExcept( 'wp_enqueue_scripts', 'enqueue_delay_script', 1 );
		add_filter( 'lionboost_delay_js_version_js_script', [ $this, 'set_js_version' ] );
	}

	public function tear_down() {
		unset( $_GET['nolionboost'] );
		remove_filter( 'pre_get_lionboost_option_delay_js', [ $this, 'set_delay_js_option' ] );
		remove_filter( 'lionboost_delay_js_version_js_script', [ $this, 'set_js_version' ] );

		$this->delay_js = false;
		wp_dequeue_script( 'lionboost-delay' );
		wp_deregister_script( 'lionboost-delay' );
		$this->restoreWpHook( 'wp_enqueue_scripts' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $html, $expected ) {
		$this->donotlionboostoptimize = $config['donotoptimize'];
		$this->delay_js            = $config['delay_js'];
		$this->js_version          = $config['js_version'];

		add_filter( 'pre_get_lionboost_option_delay_js', [ $this, 'set_delay_js_option' ] );

		if ( $config['bypass'] ) {
			$_GET['nolionboost'] = 1;
		}

		do_action( 'wp_enqueue_scripts' );
		$this->assertSame(
			! $config['donotoptimize'] && ! $config['bypass'] && ! empty( $config['delay_js'] ),
			wp_script_is( 'lionboost-delay', 'enqueued' )
		);
	}

	public function set_delay_js_option() {
		return $this->delay_js;
	}

	public function set_js_version() {
		return $this->js_version;
	}

}
