<?php

namespace LionBoost\Tests\Unit\inc\Engine\CDN\Subscriber;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\CDN\CDN;
use LionBoost\Engine\CDN\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\CDN\Subscriber::rewrite
 * @group  CDN
 */
class Test_Rewrite extends TestCase {
	private $cdn;
	private $options;

	public function setUp(): void {
		parent::setUp();

		$this->cdn     = Mockery::mock( CDN::class );
		$this->options = Mockery::mock( Options_Data::class );

		Functions\when( 'is_lionboost_post_excluded_option' )->justReturn( false );
		Functions\when( 'home_url' )->justReturn( 'https://example.org' );
		Functions\when( 'add_query_arg' )->justReturn( '' );
	}

	public function addDataProvider(): array {
		return $this->getTestData( __DIR__, 'rewriteUnit' );
	}

	/**
	 * @dataProvider addDataProvider
	 */
	public function testShouldRewriteBasedOnDriver( array $config, array $expected ) {

		$subscriber = new Subscriber(
			$this->options,
			$this->cdn
		);

		$this->options->shouldReceive( 'get' )
			->with( 'cdn', 0 )
			->andReturn( $config['cdn_enabled'] );

		if ( $expected['rewrite_called'] ) {
			$this->cdn->shouldReceive( 'rewrite' )
				->once()
				->andReturn( $config['rewritten_html'] );
		} else {
			$this->cdn->shouldNotReceive( 'rewrite' );
		}

		$this->assertSame( $expected['html'], $subscriber->rewrite( $config['html'] ) );
	}
}
