<?php

namespace LionBoost\Tests\Unit\inc\Addon\Cloudflare\Cloudflare;

use Brain\Monkey\Functions;
use Mockery;
use WP_Error;
use LionBoost\Addon\Cloudflare\Cloudflare;
use LionBoost\Addon\Cloudflare\API\Endpoints;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Cloudflare::set_browser_cache_ttl
 *
 * @group Cloudflare
 */
class TestSetBrowserCacheTtl extends TestCase {
	private $options;
	private $endpoints;
	private $cloudflare;

	protected function setUp(): void {
		parent::setUp();

		$this->stubTranslationFunctions();

		Functions\when( 'get_transient' )
			->justReturn( true );

		$this->options    = Mockery::mock( Options_Data::class );
		$this->endpoints  = Mockery::mock( Endpoints::class );
		$this->cloudflare = new Cloudflare( $this->options, $this->endpoints );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		Functions\expect( 'is_wp_error' )
			->once()
			->andReturn( $config['request_error'] );

		$this->options->expects()
			->get( 'cloudflare_zone_id', '' )
			->andReturn( $config['zone_id'] );

		if ( is_array( $config['response'] ) && isset( $config['response']['body'] ) ) {
			$body = json_decode( $config['response']['body'] );
			$response = $body->result;
		} else {
			$response = $config['response'];
		}

		$this->endpoints->shouldReceive( 'update_browser_cache_ttl' )
			->with( $config['zone_id'], $config['value'] )
			->atMost()
			->once()
			->andReturn( $response );

		$result = $this->cloudflare->set_browser_cache_ttl( $config['value'] );

		if ( 'error' === $expected ) {
			$this->assertInstanceOf(
				WP_Error::class,
				$result
			);
		} else {
			$this->assertSame(
				$expected,
				$result
			);
		}
	}
}
