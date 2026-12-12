<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\LiteSpeed;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\LiteSpeed::litespeed_clean_domain
 *
 * @group  LiteSpeed
 * @group  ThirdParty
 */
use HeaderCollector;

class Test_LitespeedCleanHome extends LiteSpeedTestCase {

	public function testShouldPurgeHome( ) {

		do_action( 'before_lionboost_clean_home','',home_url());

		$this->assertSame(
			['X-LiteSpeed-Purge: /','X-LiteSpeed-Purge: /page/'],
			HeaderCollector::$headers
		);

	}

}
