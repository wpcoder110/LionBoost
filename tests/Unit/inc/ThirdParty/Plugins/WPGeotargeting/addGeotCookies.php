<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\WPGeotargeting;

use LionBoost\ThirdParty\Plugins\WPGeotargeting;


use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Filters;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\WPGeotargeting::add_geot_cookies
 */
class Test_addGeotCookies extends TestCase {

    /**
     * @var WPGeotargeting
     */
    protected $wpgeotargeting;

    public function set_up() {
        parent::set_up();

        $this->wpgeotargeting = new WPGeotargeting();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		Filters\expectApplied('lionboost_geotargetingwp_enabled_cookies')->with([ 'country' ])->andReturn($config['enabled_cookies']);
        $this->assertSame($expected, $this->wpgeotargeting->add_geot_cookies($config['cookies']));
    }
}
