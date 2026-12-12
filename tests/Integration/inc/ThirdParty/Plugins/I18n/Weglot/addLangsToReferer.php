<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\I18n\Weglot;

use LionBoost\ThirdParty\Plugins\I18n\Weglot;
use LionBoost\Tests\Integration\TestCase;
use Brain\Monkey\Functions;


/**
 * Test class covering \LionBoost\ThirdParty\Plugins\I18n\Weglot::add_langs_to_referer
 * @group Weglot
 */
class Test_addLangsToReferer extends TestCase {

    /**
     * @var Weglot
     */
    protected $weglot;

    public function setUp(): void {
        parent::setUp();

        $this->weglot = new Weglot();
    }

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
        Functions\expect('weglot_get_current_language')->andReturn($config['lang']);

		$this->assertSame(
			$config['expected'],
			apply_filters( 'lionboost_admin_bar_referer', $config['referer'] )
		);
	}
}
