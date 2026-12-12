<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\WPGeotargeting;

use LionBoost\ThirdParty\Plugins\WPGeotargeting;


use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Functions;
use Brain\Monkey\Filters;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\WPGeotargeting::deactivate_geotargetingwp
 */
class Test_deactivateGeotargetingwp extends TestCase {

    /**
     * @var WPGeotargeting
     */
    protected $wpgeotargeting;

    public function set_up() {
        parent::set_up();

        $this->wpgeotargeting = new WPGeotargeting();
    }

    public function testShouldDoAsExpected( )
    {
		Filters\expectRemoved('lionboost_htaccess_mod_rewrite')->with([$this->wpgeotargeting, 'return_false'], 72);
		Filters\expectRemoved('lionboost_cache_dynamic_cookies')->with([$this->wpgeotargeting, 'add_geot_cookies']);
		Filters\expectRemoved('lionboost_cache_mandatory_cookies')->with([$this->wpgeotargeting, 'add_geot_cookies']);

		Functions\expect('flush_lionboost_htaccess');
		Functions\expect('lionboost_generate_config_file');

		Functions\expect('update_option')->with('geotWP-deactivated', true);


		$this->wpgeotargeting->deactivate_geotargetingwp();
    }
}
