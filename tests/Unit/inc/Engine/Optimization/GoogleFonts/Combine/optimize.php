<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\GoogleFonts\Combine;

use Brain\Monkey\{Filters, Functions};
use Mockery;
use LionBoost\Engine\Optimization\GoogleFonts\{AbstractGFOptimization, Combine};
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\GoogleFonts\Combine::optimize
 *
 * @uses \LionBoost\Logger\Logger::info
 * @uses \LionBoost\Logger\Logger::debug
 * @uses \LionBoost\Engine\Optimization\GoogleFonts\Combine::parse
 * @uses \LionBoost\Engine\Optimization\GoogleFonts\Combine::get_combined_url
 *
 * @group  Optimize
 * @group  GoogleFonts
 */
class Test_Optimize extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldCombineGoogleFonts( $config, $html, $expected ) {
		$this->stubWpParseUrl();

		Functions\when( 'wp_parse_args' )->alias( function( $value ) {
			parse_str( $value, $r );

			return $r;
		} );

		Functions\when( 'esc_url' )->alias( function( $url ) {
			return str_replace( [ '&amp;', '&' ], '&#038;', $url );
		} );

		if ( false !== $config['swap'] ) {
			Filters\expectApplied( 'lionboost_combined_google_fonts_display' )
				->with('swap', Mockery::type( AbstractGFOptimization::class ) )
				->andReturn( $config['swap'] );
		}


		Filters\expectApplied( 'lionboost_disable_google_fonts_preload' )
			->andReturn( $config['disable_preload'] );

		Filters\expectApplied( 'lionboost_exclude_locally_host_fonts' )
			->andReturn( $config['exclude_locally_host_fonts'] ?? [] );


		$combine = new Combine();
		$optimized_html = $combine->optimize( $html );

		if ( is_string( $expected ) ) {
			$this->assertSame(
				$this->format_the_html( $expected ),
				$this->format_the_html( $optimized_html )
			);
		} else if ( is_array( $expected ) ) {
			$this->assertSame( $expected['fonts'], $combine->get_font_urls() );
		}
	}
}
