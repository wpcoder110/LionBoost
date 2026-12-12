<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WordPressCom;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WordPressCom::purge_wp_cache
 *
 * @group  WordPressCom
 * @group  ThirdParty
 * @group  Hostings
 */
class Test_PurgeWpCache extends TestCase {
	public function testShouldPurgeWpCache( ) {
		wp_cache_set( 'homepage_cache', 'Homepage content' );

		do_action( 'lionboost_after_clean_domain' );

		$this->assertFalse( wp_cache_get( 'homepage_cache' ) );
	}
}
