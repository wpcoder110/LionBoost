<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Optimization\AMP;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\AMP::exclude_script_from_delay_js
 * @group  ThirdParty
 * @group  WithAmp
 */
class Test_ExcludeScriptFromDelayJs extends TestCase
{
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldExcludeScriptWhenAmpPresent($config, $expected) {
		$this->assertEquals($expected['excluded'], apply_filters( 'lionboost_delay_js_exclusions', $config['excluded']));
	}

}
