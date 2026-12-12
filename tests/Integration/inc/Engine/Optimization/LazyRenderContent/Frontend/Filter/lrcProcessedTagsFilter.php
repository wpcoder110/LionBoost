<?php
namespace LionBoost\Tests\Integration\inc\Engine\Optimization\LazyRenderContent\Frontend\Filter;

use LionBoost\Engine\Optimization\LazyRenderContent\Frontend\Processor\Dom;
use LionBoost\Engine\Optimization\LazyRenderContent\Frontend\Processor\HelperTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\LazyRenderContent\Frontend\ProcessorHelperTrait::get_processed_tags()
 *
 * @group PerformanceHints
 */
class Test_lrcProcessedTagsFilter extends TestCase
{
	public function testShouldReturnAsExpected() {
		add_filter( 'lionboost_lrc_processed_tags', function( $tags ) {
			$tags[]= 'h2';
			$tags[]= 'h1';
			$tags[]= 'li';

			return $tags;
		});

		$dom      = new Dom();
		$method   = $this->get_reflective_method( 'get_processed_tags', $dom );
		$result   = $method->invoke( $dom );

		$expected = [ 'DIV', 'MAIN', 'FOOTER', 'SECTION', 'ARTICLE', 'HEADER', 'H2', 'H1', 'LI' ];

		$this->assertSame( $expected, $result );
	}
}
