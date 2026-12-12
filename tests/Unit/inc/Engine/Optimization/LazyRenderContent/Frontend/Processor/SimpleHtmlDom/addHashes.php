<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\LazyRenderContent\Frontend\Processor\SimpleHtmlDom;

use LionBoost\Engine\Optimization\LazyRenderContent\Frontend\Processor\SimpleHtmlDom;
use LionBoost\Tests\Unit\TestCase;

/**
 * @group LRC
 */
class TestAddHashes extends TestCase {
	private $processor;

	public function set_up() {
		parent::set_up();

		$this->processor = new SimpleHtmlDom();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $html, $expected ) {
		$this->assertSame(
			$this->format_the_html( $expected ),
			$this->format_the_html( $this->processor->add_hashes( $html ) )
		);
	}
}
