<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\CDN\Cloudflare;

use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Admin\Options_Data;
use LionBoost\ThirdParty\Plugins\CDN\Cloudflare;
use LionBoost\Engine\Admin\Beacon\Beacon;
use Brain\Monkey\Functions;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\CDN\CloudflareFacade;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\CDN\Cloudflare::add_cdn_helper_message
 */
class Test_addCdnHelperMessage extends TestCase {

    /**
     * @var Options_Data
     */
    protected $options;

    /**
     * @var Options
     */
    protected $options_api;

    /**
     * @var Beacon
     */
    protected $beacon;

    /**
     * @var Cloudflare
     */
    protected $cloudflare;

	/**
	 * @var CloudflareFacade
	 */
	protected $facade;

    public function set_up() {
        parent::set_up();
        $this->options = Mockery::mock(Options_Data::class);
        $this->options_api = Mockery::mock(Options::class);
        $this->beacon = Mockery::mock(Beacon::class);
		$this->facade = Mockery::mock(CloudflareFacade::class);

        $this->cloudflare = new Cloudflare($this->options, $this->options_api, $this->beacon, $this->facade);
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		Functions\when('is_plugin_active')->justReturn($config['plugin_enabled']);
		Functions\when('get_option')->alias(function ($name) use ($config) {
			if('cloudflare_api_email' === $name) {
				return $config['cf_email'];
			}
			if('cloudflare_api_key' === $name) {
				return $config['cf_key'];
			}
			if('cloudflare_cached_domain_name' === $name) {
				return $config['cf_domain'];
			}
		});
        $this->assertSame($expected, $this->cloudflare->add_cdn_helper_message($config['addons']));
    }
}
