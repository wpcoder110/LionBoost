<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\LiteSpeed;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\LiteSpeed::litespeed_clean_domain
 *
 * @group  LiteSpeed
 * @group  ThirdParty
 */
use HeaderCollector;

class Test_LitespeedCleanDomain extends LiteSpeedTestCase {

	public function testShouldPurgeAll( ) {


		do_action( 'before_lionboost_clean_domain','','',home_url());
		$this->assertSame(
			['X-LiteSpeed-Purge: *'],
			HeaderCollector::$headers
		);

	}

}
