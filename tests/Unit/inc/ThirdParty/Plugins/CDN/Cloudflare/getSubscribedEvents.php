<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\CDN\Cloudflare;

use Mockery;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\ThirdParty\Plugins\CDN\{Cloudflare,CloudflareFacade};
use LionBoost\Admin\Options_Data;
use LionBoost\Admin\Options;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\CDN\Cloudflare::get_subscribed_events
 *
 * @group ThirdParty
 * @group CloudflarePlugin
 */
class Test_getSubscribedEvents extends TestCase {

    public function testShouldReturnSubscribedEventsArray() {
        $events = [
            'admin_notices'                       => [
                [ 'display_server_pushing_mode_notice' ],
                [ 'display_apo_cookies_notice' ],
                [ 'display_apo_cache_notice' ],
            ],
            'lionboost_display_input_do_cloudflare'  => 'hide_addon_radio',
            'lionboost_cloudflare_field_settings'    => 'update_addon_field',
            'pre_get_lionboost_option_do_cloudflare' => 'disable_cloudflare_option',
            'lionboost_after_clean_domain'           => 'purge_cloudflare',
            'after_lionboost_clean_files'            => 'purge_cloudflare_partial',
            'after_lionboost_clean_home'             => 'purge_cloudflare_home',
            'lionboost_after_automatic_cache_purge'  => 'purge_cloudflare_after_automatic_purge',
            'lionboost_saas_complete_job_status'     => 'purge_cloudflare_after_usedcss',
            'lionboost_rucss_after_clearing_usedcss' => 'purge_cloudflare_after_usedcss',
            'admin_post_lionboost_enable_separate_mobile_cache' => 'enable_separate_mobile_cache',
            'lionboost_cdn_helper_addons'            => 'add_cdn_helper_message',
            'init'                                => 'unregister_cloudflare_clean_on_post',
        ];

        $this->assertSame(
            $events,
            Cloudflare::get_subscribed_events()
        );
    }
}