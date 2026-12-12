<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\GoogleFonts\Subscriber;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\GoogleFonts\Combine;
use LionBoost\Engine\Optimization\GoogleFonts\CombineV2;
use LionBoost\Engine\Optimization\GoogleFonts\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\GoogleFonts\Subscriber::preconnect
 *
 * @group GoogleFonts
 */
class Test_Preconnect extends TestCase {
	private $options;
	private $subscriber;

	public function setUp(): void {
		parent::setUp();

		$this->options    = Mockery::mock( Options_Data::class );
		$this->subscriber = new Subscriber( Mockery::mock( Combine::class ), Mockery::mock( CombineV2::class ), $this->options );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpectedArray( $bypass, $option_value, $urls, $relation_type, $user_logged_in, $cache_logged_user, $expected ) {
		Functions\when( 'lionboost_bypass' )->justReturn( $bypass );

		if ( ! $bypass ) {
			$this->options->shouldReceive( 'get' )
				->with( 'minify_google_fonts', 0 )
				->once()
				->andReturn( $option_value );

			if ( $user_logged_in ) {
				$this->options->shouldReceive( 'get' )
					->once()
					->with( 'cache_logged_user', 0 )
					->andReturn( $cache_logged_user );
			}

			Functions\when( 'is_user_logged_in' )->justReturn( $user_logged_in );
		} else {
			$this->options->shouldReceive( 'get' )
				->never();
		}

		$this->assertSame(
			$expected,
			$this->subscriber->preconnect( $urls, $relation_type )
		);
	}
}
