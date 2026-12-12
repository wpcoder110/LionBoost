<?php

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Beacon;

use Brain\Monkey\Filters;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Admin\Beacon\Beacon::get_suggest
 *
 * @group Beacon
 */
class Test_GetSuggest extends TestCase {
	public function testShouldReturnDocumentationUrl() {
		$beacon = new Beacon();

		$this->assertSame(
			[
				'id'  => 'lazyload',
				'url' => Beacon::DOCS_URL,
			],
			$beacon->get_suggest( 'lazyload' )
		);
	}

	public function testShouldReturnFilteredUrl() {
		Filters\expectApplied( 'lionboost_docs_url' )
			->once()
			->with( Beacon::DOCS_URL, 'cdn' )
			->andReturn( 'https://example.org/docs/cdn' );

		$beacon = new Beacon();

		$this->assertSame(
			[
				'id'  => 'cdn',
				'url' => 'https://example.org/docs/cdn',
			],
			$beacon->get_suggest( 'cdn' )
		);
	}
}
