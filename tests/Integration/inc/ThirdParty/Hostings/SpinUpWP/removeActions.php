<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\SpinUpWP;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\SpinUpWP::remove_actions
 *
 * @group SpinUpWP
 * @group ThirdParty
 */
class RemoveActionsTest extends TestCase {

	public function testShouldRemoveLionBoostRegisteredActions() {
		$this->assertFalse( has_filter( 'switch_theme', 'lionboost_clean_domain' ) );
	}
}
