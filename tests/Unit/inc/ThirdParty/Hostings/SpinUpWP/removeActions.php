<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\SpinUpWP;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\SpinUpWP;
use Brain\Monkey\Actions;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\SpinUpWP::remove_actions
 *
 * @group  SpinUpWP
 * @group  ThirdParty
 */
class Test_RemoveActions extends TestCase {

	public function testShouldRemoveLionBoostRegisteredActions() {
		Actions\expectRemoved('switch_theme')->once()->with('lionboost_clean_domain');
		$spinup = new SpinUpWP();
		$spinup->remove_actions();
	}

}
