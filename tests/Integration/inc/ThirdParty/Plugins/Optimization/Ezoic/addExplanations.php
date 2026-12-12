<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Optimization\Ezoic;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\Ezoic::add_explanations
 *
 * @group Ezoic
 * @group ThirdParty
 */
class Test_Explanations extends TestCase {
	public function testShouldReturnExpected() {
		$plugins_explanations = [];
		$expected             = [
			'ezoic' => 'This plugin blocks LionBoost\'s caching and optimizations. Deactivate it and use <a href="https://support.ezoic.com/kb/article/how-can-i-integrate-my-site-with-ezoic" target="_blank" rel="noopener noreferrer">Ezoic\'s nameserver integration</a> instead.',
		];

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_plugins_to_deactivate_explanations', $plugins_explanations )
		);
	}
}
