<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Settings\Page;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Admin\Database\Optimization;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Admin\Settings\{Page, Render, Settings};
use LionBoost\Engine\Optimization\DelayJS\Admin\SiteList;
use LionBoost\Tests\Unit\TestCase;

/**
 * @covers \LionBoost\Engine\Admin\Settings\Page::enable_separate_cache_files_mobile
 *
 * @group SettingsPage
 */
class TestEnableSeparateCacheFilesMobile extends TestCase {
    private $page;
	private $beacon;
	private $options;

	protected function setUp(): void {
		parent::setUp();

		$this->beacon       = Mockery::mock( Beacon::class );
		$this->options      = Mockery::mock( Options_Data::class );
		$config = [
			'slug'       => 'lionboost',
			'title'      => 'LionBoost',
			'capability' => 'lionboost_manage_options',
		];

		$template_path = 'vfs://public/wp-content/plugins/lionboost/views';

		$this->page = new Page(
			$config,
			Mockery::mock( Settings::class ),
			Mockery::mock( Render::class ),
			$this->beacon,
			Mockery::mock( Optimization::class ),
			Mockery::mock( SiteList::class ),
			$template_path,
			$this->options
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldEnableSeparateCacheFilesMobile( $config ) {
		$this->options->shouldReceive( 'get' )
				->atLeast()
				->times(1)
				->andReturnUsing(function( $option, $value ) use($config) {
					if ( 'cache_mobile' === $option ) {
						return $config['cache_mobile'];
					}

					if ( 'do_caching_mobile_files' === $option ) {
						return $config['do_caching_mobile_files'];
					}
				});

		if ( ! $config['cache_mobile'] || $config['do_caching_mobile_files'] ) {
			$this->shouldBail();
		} else {
			$this->shouldSetOption( $config );
		}

        $this->page->enable_separate_cache_files_mobile();
	}

	public function shouldBail() {
        $this->options->shouldReceive( 'set' )->never();
        $this->options->shouldReceive( 'get_options' )->never();
		Functions\expect( 'update_option' )->never();
	}

	public function shouldSetOption( $config ) {
        $this->options->shouldReceive( 'set' )
		              ->once()
		              ->with( 'do_caching_mobile_files', $config['do_caching_mobile_files'] );

		$this->options->shouldReceive( 'get_options' )
		              ->once();

		Functions\expect( 'update_option' )->once();
	}

}
