<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\CDN\Cloudflare;

use Mockery;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\ThirdParty\Plugins\CDN\{Cloudflare,CloudflareFacade};
use LionBoost\Admin\Options_Data;
use LionBoost\Admin\Options;
use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\CDN\Cloudflare::disable_cloudflare_option
 *
 * @group ThirdParty
 * @group CloudflarePlugin
 */
class Test_disableCloudflareOption extends TestCase {

    /**
     * @var Options_Data
     */
    protected $options;

	/**
	 * @var Beacon
	 */
	protected $beacon;

    /**
     * @var Options
     */
    protected $option_api;

    /**
     * @var Cloudflare
     */
    protected $cloudflare;

    public function set_up() {
        parent::set_up();
        $this->options = Mockery::mock(Options_Data::class);
		$this->option_api = Mockery::mock(Options::class);
		$this->beacon = Mockery::mock(Beacon::class);

        $this->cloudflare = new Cloudflare($this->options, $this->option_api, $this->beacon, Mockery::mock( CloudflareFacade::class) );
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldDoAsExpected( $config, $expected )
    {
		Functions\expect('is_plugin_active')->with('cloudflare/cloudflare.php')->andReturn($config['plugin_active']);
		Functions\when('get_option')->alias(function ($name) use ($config) {
			if('cloudflare_api_email' === $name) {
				return $config['cloudflare_api_email'];
			}
			if('cloudflare_api_key' === $name) {
				return $config['cloudflare_api_key'];
			}

			if('cloudflare_cached_domain_name' === $name) {
				return $config['cloudflare_cached_domain_name'];
			}

			return null;
		});
		$this->assertSame($expected['enabled'], $this->cloudflare->disable_cloudflare_option($config['enabled']));
    }
}
