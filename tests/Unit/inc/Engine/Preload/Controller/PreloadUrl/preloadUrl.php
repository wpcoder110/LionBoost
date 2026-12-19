<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Controller\PreloadUrl;

use Brain\Monkey\Functions;
use Brain\Monkey\Filters;
use Mockery;
use WP_Filesystem_Direct;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Preload\Controller\{PreloadUrl, Queue};
use LionBoost\Engine\Preload\Database\Queries\Cache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Preload\Controller\PreloadUrl::preload_url
 *
 * @group Preload
 */
class Test_PreloadUrl extends TestCase {
	protected $queue;
	protected $query;
	protected $options;
	protected $controller;
	protected $file_system;

	protected function setUp(): void {
		parent::setUp();

		$this->options     = Mockery::mock( Options_Data::class );
		$this->query       = $this->createMock( Cache::class );
		$this->queue       = Mockery::mock( Queue::class );
		$this->file_system = Mockery::mock( WP_Filesystem_Direct::class );
		$this->controller  = Mockery::mock( PreloadUrl::class . '[get_mobile_user_agent_prefix,is_already_cached]',
			[
				$this->options,
				$this->queue,
				$this->query,
				$this->file_system,
			]
		)->shouldAllowMockingProtectedMethods();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config ) {

		Functions\expect( 'get_transient' )
			->atMost()
			->once()
			->with( 'lionboost_preload_check_duration' )
			->andReturn( $config['transient_check_duration'] );

		$this->options->expects()->get( 'do_caching_mobile_files', false )
			->andReturn( $config['cache_mobile'] );
		$this->controller->expects()->is_already_cached( $config['url'] )
			->andReturn( $config['cache_exists'] );

		$this->expectDesktopRequest( $config );
		$this->expectMobileRequest( $config );

		if ( false === $config['transient_check_duration'] ) {
			Functions\expect( 'get_transient' )
				->atMost()
				->once()
				->with( 'lionboost_preload_previous_requests_durations' )
				->andReturn( false );

			Functions\expect( 'set_transient' )
				->atMost()
				->once()
				->with( 'lionboost_preload_previous_requests_durations', Mockery::type( 'int' ), 300 );

			Functions\expect( 'set_transient' )
				->atMost()
				->once()
				->with( 'lionboost_preload_check_duration', Mockery::type( 'int' ), 60 );
		}

		$this->controller->preload_url( $config['url'] );
	}

	protected function expectDesktopRequest( $config ) {
		if ( $config['cache_exists'] ) {

			Functions\expect( 'lionboost_safe_http_get' )
			->with( $config['url'] . '/', $config['request']['config'] )
			->never();

			return;
		}

		Functions\expect( 'lionboost_safe_http_get' )
			->with( $config['url'] . '/', $config['request']['config'] );

		$delay_value = 500000;

		if ( isset( $config['lionboost_preload_delay_between_requests'] ) ) {
			$delay_value = $config['lionboost_preload_delay_between_requests'];
		}

		Filters\expectApplied( 'lionboost_preload_delay_between_requests' )->with( 500000 )->andReturn( $delay_value );
	}

	protected function expectMobileRequest( $config ) {
		if (
			$config['cache_exists']
			||
			! $config['cache_mobile']
		) {
			return;
		}

		$this->controller->expects()->get_mobile_user_agent_prefix()
			->andReturn( $config['user_agent'] );

		Functions\expect( 'lionboost_safe_http_get' )
			->with( $config['url'] . '/', $config['request_mobile']['config'] );
	}
}
