<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WPEngine;

use WpeCommon;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPEngine::clean_wpengine
 *
 * @group  WPEngine
 * @group  ThirdParty
 */
class Test_CleanWPEngine extends TestCase {

	public static function tear_down_after_class() {
		parent::tear_down_after_class();

		WpeCommon::resetCounters();
	}

	public function set_up() {
		parent::set_up();

		WpeCommon::resetCounters();
	}

	public function testShouldCleanWPEngine() {
		do_action( 'lionboost_after_clean_domain' );

		$this->assertEquals( 1, WpeCommon::getNumberTimesPurgeMemcachedCalled() );
		$this->assertEquals( 1, WpeCommon::getNumberTimesVarnishCacheCalled() );
	}
}
