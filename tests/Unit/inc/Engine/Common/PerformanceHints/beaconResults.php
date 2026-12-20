<?php
namespace LionBoost\Tests\Unit\inc\Engine\Common\PerformanceHints;

use LionBoost\Engine\Common\PerformanceHints\BeaconResults;
use PHPUnit\Framework\TestCase;

final class BeaconResultsTest extends TestCase {
	public function testRejectsMalformedOrOversizedEnvelopes() {
		foreach ( [ '{', 'null', '[]', '{"lcp":false}', '{"unknown":["ignored"]}', str_repeat( ' ', 1048576 ) . '{"lcp":[]}' ] as $json ) {
			$this->assertSame( [], BeaconResults::decode( $json ) );
		}
	}

	public function testRetainsEncodedPathsAndKeyedResources() {
		$results = BeaconResults::decode( '{"lcp":[{"src":"test.jpg"},42],"preload_fonts":["a%20b.woff2",false],"preconnect_external_domain":{"a":"example.org","b":{}},"lrc":[null,["x"]]}' );
		$this->assertSame( [ 'a%20b.woff2' ], $results['preload_fonts'] );
		$this->assertSame( [ 'example.org' ], $results['preconnect_external_domain'] );
		$this->assertSame( [], $results['lrc'] );
		$this->assertCount( 1, $results['lcp'] );
		$this->assertSame( 'test.jpg', $results['lcp'][0]->src );
	}
}
