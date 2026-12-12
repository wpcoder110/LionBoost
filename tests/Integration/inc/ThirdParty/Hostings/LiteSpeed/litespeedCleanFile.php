<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\LiteSpeed;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\LiteSpeed::litespeed_clean_domain
 *
 * @group  LiteSpeed
 * @group  ThirdParty
 */
use HeaderCollector;

class Test_LitespeedCleanFile extends LiteSpeedTestCase {

	public function testShouldPurgeFile( ) {

		do_action( 'before_lionboost_clean_file',"http://www.example.com/hello-world/");

		$this->assertSame(
			['X-LiteSpeed-Purge: /hello-world/'],
			HeaderCollector::$headers
		);

	}

}
