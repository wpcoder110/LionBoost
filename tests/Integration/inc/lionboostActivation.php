<?php

namespace LionBoost\Tests\Integration\inc;

use Brain\Monkey\Functions;
use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering ::lionboost_activation
 *
 * @group Admin_Only
 * @group Activation
 */
class Test_LionBoostActivation extends TestCase {

	public function testShouldNotLoadHostingFilesWhenNotInActivation() {
		Functions\expect( 'lionboost_get_constant' )
			->with( 'O2SWITCH_VARNISH_PURGE_KEY' )
			->andReturn( 'varnish_key' );

		$included_files = get_included_files();

		$this->assertNotContains( LIONBOOST_3RD_PARTY_PATH . 'hosting/wpengine.php', $included_files );
		$this->assertNotContains( LIONBOOST_3RD_PARTY_PATH . 'hosting/o2switch.php', $included_files );
	}
}
