<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Optimization\AMP;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\CDN\Subscriber;
use LionBoost\ThirdParty\Plugins\Optimization\AMP;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\AMP::exclude_script_from_delay_js
 * @group  ThirdParty
 * @group  WithAmp
 */
class Test_ExcludeScriptFromDelayJs extends TestCase
{

	private $amp;
	private $cdn_subscriber;

	public function setUp() : void {
		parent::setUp();

		$this->cdn_subscriber = Mockery::mock( Subscriber::class );
		$this->amp            = new AMP( $this->cdn_subscriber );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected($config, $expected) {
		$this->assertEquals($expected['excluded'], $this->amp->exclude_script_from_delay_js($config['excluded']));
	}

}
