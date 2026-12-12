<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Jetpack;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\Jetpack;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Jetpack::is_activated
 *
 * A namespaced class_exists() override for LionBoost\ThirdParty\Plugins was
 * evaluated and rejected here, same as PDFEmbedder/isActivated.php and
 * I18n/Weglot/isActivated.php: Jetpack.php itself lives in that namespace and
 * calls class_exists( 'Jetpack' ) unqualified inside its own, untouched
 * get_subscribed_events(), so declaring an override there breaks PHPStan's
 * built-in class-exists type-narrowing extension for that call. eval() +
 * @runInSeparateProcess sidesteps it by genuinely defining the Jetpack class
 * in an isolated process.
 *
 * @group Jetpack
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	public function testShouldReturnFalseWhenJetpackClassMissing() {
		$this->assertFalse( Jetpack::is_activated() );
	}

	/**
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	public function testShouldReturnTrueWhenJetpackClassPresent() {
		eval( 'class Jetpack {}' );

		$this->assertTrue( Jetpack::is_activated() );
	}
}
