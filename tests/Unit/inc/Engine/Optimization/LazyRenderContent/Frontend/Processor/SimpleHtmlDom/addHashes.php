<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\LazyRenderContent\Frontend\Processor\SimpleHtmlDom;

use LionBoost\Engine\Optimization\LazyRenderContent\Frontend\Processor\{Processor, Dom, Regex};
use LionBoost\Tests\Unit\TestCase;

/**
 * @group LRC
 */
class TestAddHashes extends TestCase {
	public function testLegacySelectionUsesNativeFallback() {
		$processor = new Processor();
		$processor->set_processor( 'simplehtmldom' );
		$this->assertInstanceOf( extension_loaded( 'dom' ) ? Dom::class : Regex::class, $processor->get_processor() );
	}
}
