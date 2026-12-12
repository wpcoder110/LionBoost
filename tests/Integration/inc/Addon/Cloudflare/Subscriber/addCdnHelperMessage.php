<?php

namespace LionBoost\Tests\Integration\inc\Addon\Cloudflare\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Addon\Cloudflare\Subscriber::add_cdn_helper_message
 * @group Cloudflare
 */
class Test_addCdnHelperMessage extends TestCase {
    // Not needed here: the settings trait's set_up() write to lionboost_settings triggers the
    // Cloudflare Subscriber's own real zone lookup before this test gets a chance to mock it.
    protected static $use_settings_trait = false;

    public function tear_down()
    {
        parent::tear_down();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
        $this->assertSame($expected, apply_filters('lionboost_cdn_helper_addons', $config['addons']));
    }
}
