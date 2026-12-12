<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\SpinUpWP;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\SpinUpWP;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\SpinUpWP::purge_site
 *
 * @group  SpinUpWP
 * @group  ThirdParty
 */
class Test_PurgeSite extends TestCase {

	public function testShouldCallSpinUpPurgeSite() {
		Functions\expect( 'spinupwp_purge_site' )
			->once();

		$spinup = new SpinUpWP();
		$spinup->purge_site();
	}

}
