<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\SpinUpWP;

use LionBoost\Tests\Integration\TestCase;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\SpinUpWP::purge_site
 *
 * @group  SpinUpWP
 * @group  ThirdParty
 */
class Test_PurgeSite extends TestCase {

	public function testShouldCallSpinUpPurgeSite( ) {
		Functions\expect( 'spinupwp_purge_site' )->once();

		do_action( 'lionboost_after_clean_domain' );
	}

}
