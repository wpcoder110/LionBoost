<?php

namespace LionBoost\Tests\Unit\inc\Addon\Cloudflare\Subscriber;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Addon\Cloudflare\Subscriber;
use LionBoost\Addon\Cloudflare\Cloudflare;
use LionBoost\Admin\{Options, Options_Data};
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Addon\Cloudflare\Auth\AuthFactoryInterface;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Subscriber::save_cloudflare_old_settings
 *
 * @group Cloudflare
 */
class TestSaveCloudflareOldSettings extends TestCase {
	private $options_api;
	private $options;
	private $cloudflare;

	private $factory;

	private $subscriber;

	protected function setUp(): void {
		parent::setUp();

		$this->options_api = Mockery::mock( Options::class );
		$this->options     = Mockery::mock( Options_Data::class );
		$this->cloudflare  = Mockery::mock( Cloudflare::class );
		$this->factory = Mockery::mock( AuthFactoryInterface::class );
		$this->subscriber  = new Subscriber( $this->cloudflare, $this->options, $this->options_api, $this->factory );

	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		Functions\when( 'current_user_can' )
			->justReturn( $config['cap'] );

			Functions\expect( 'is_wp_error' )
			->atMost()
			->once()
			->andReturn( false )
			->andAlsoExpectIt()
			->andReturn( $config['error'] );

		$this->cloudflare->shouldReceive( 'check_connection' )
			->with($config['cloudflare_zone_id'])
			->andReturn( true );

		$this->cloudflare->shouldReceive( 'get_settings' )
			->atMost()
			->once()
			->andReturn( $config['result'] );

		$this->assertSame(
			$expected,
			$this->subscriber->save_cloudflare_old_settings( $config['value'], $config['old_value'] )
		);
	}
}
