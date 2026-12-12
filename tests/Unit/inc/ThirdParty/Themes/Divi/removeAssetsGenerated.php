<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Divi;

use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Divi;
use WP_Theme;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Divi::remove_assets_generated
 *
 * @group  ThirdParty
 */
class Test_RemoveAssetsGenerated extends TestCase
{
	protected $subscriber;
	protected $options;
	protected function setUp(): void
	{
		parent::setUp();
		$options_api = Mockery::mock( Options::class );
		$this->options     = Mockery::mock( Options_Data::class );
		$delayjs_html     = Mockery::mock( HTML::class );
		$theme       = new WP_Theme( 'Divi', 'wp-content/themes/' );
		Functions\when( 'wp_get_theme' )->justReturn( $theme );
		$this->subscriber = new Divi($options_api, $this->options, $delayjs_html);
	}


	public function testShouldReturnAsExpected() {
		Functions\expect('remove_all_actions')->with('et_dynamic_late_assets_generated');
		$this->subscriber->remove_assets_generated();
	}
}
