<?php

namespace LionBoost\Tests\Integration\inc\admin;

use Brain\Monkey\Functions;
use LionBoost\Tests\Fixtures\DIContainer;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering ::lionboost_after_save_options
 *
 * @uses  ::lionboost_clean_domain
 * @uses  ::lionboost_clean_minify
 * @uses  ::lionboost_generate_advanced_cache_file
 * @uses  ::lionboost_valid_key
 * @uses  ::flush_lionboost_htaccess
 * @uses  ::lionboost_generate_config_file
 * @uses  ::lionboost_get_constant
 *
 * @group admin
 * @group AdminOnly
 * @group Options
 * @group SaveOptions
 */
class Test_LionBoostAfterSaveOptions extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/admin/lionboostAfterSaveOptions.php';

	protected static $use_settings_trait = true;
	protected static $transients         = [
		'lionboost_analytics_optin' => null,
	];

	private $is_apache;
	private $expected;
	private $lionboostCleanDomainEntriesBefore;
	private $lionboostCleanMinifyEntriesBefore;
	private $lionboostCleanDomainShouldNotClean;
	private $lionboostCleanMinifyShouldNotClean;
	private $dicontainer;
	private $shouldForceCdnOption;


	public function set_up() {
		self::installPreconnectExternalDomainsTable();

		parent::set_up();

		// LionBoostCDN state left by earlier tests makes the settings save check the subscription; answer it like the
		// wp_remote_get() stub this test used to have, so the check is a no-op.
		$this->config['http'] = [
			'https://lionboostcdn.me/api/subscription/example.org/status' => [
				'headers'  => [],
				'body'     => '',
				'response' => [ 'code' => '', 'message' => '' ],
				'cookies'  => [],
			],
		];

		// Unhook to avoid triggering when storing the configured settings.
		remove_action( 'update_option_lionboost_settings', 'lionboost_after_save_options' );

		// Save the original global state.
		$this->is_apache = isset( $GLOBALS['is_apache'] ) ? $GLOBALS['is_apache'] : null;

		// Initialize states.
		$this->lionboostCleanDomainEntriesBefore  = [];
		$this->lionboostCleanMinifyEntriesBefore  = [];
		$this->lionboostCleanDomainShouldNotClean = [];
		$this->lionboostCleanMinifyShouldNotClean = [];
		$this->shouldForceCdnOption            = false;
		$GLOBALS['is_apache'] = true;

		// Set up the container.
		$this->dicontainer = new DIContainer();
		$this->dicontainer->setUp();

		// Hook it back up as we're ready to test.
		add_action( 'update_option_lionboost_settings', 'lionboost_after_save_options', 10, 2 );
	}

	public function tear_down() {
		parent::tear_down();
		if ( $this->shouldForceCdnOption ) {
			remove_filter( 'pre_get_lionboost_option_cdn', [ $this, 'return_true' ] );
		}

		self::uninstallPreconnectDomainsTable();

		$this->dicontainer->tearDown();

		unset( $_POST['lionboost_after_save_options'], $GLOBALS['sitepress'], $GLOBALS['q_config'], $GLOBALS['polylang'] );

		// Restore the original state.
		if ( ! empty( $this->is_apache ) ) {
			$GLOBALS['is_apache'] = $this->is_apache;
		}
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldTriggerCleaningsWhenOptionsChange( $settings, $expected, array $config = [] ) {
		// Skip the "not an array" test as it fails in other hooked callbacks that are not checking for array.
		if ( ! is_array( $settings ) ) {
			$this->assertTrue( true ); // @phpstan-ignore-line

			return;
		}

		$this->expected    = $expected;
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->shouldForceCdnOption = ! empty( $config['force_pre_get_cdn'] );

		if ( $this->shouldForceCdnOption ) {
			add_filter( 'pre_get_lionboost_option_cdn', [ $this, 'return_true' ] );
		}

		$this->lionboost_clean_domain( true );
		$this->lionboost_clean_minify( true );
		$this->lionboost_generate_advanced_cache_file( true );
		$this->flush_lionboost_htaccess( true );

		// Run it.
		update_option( 'lionboost_settings', $settings );

		$this->lionboost_clean_domain();
		$this->lionboost_clean_minify();
		$this->lionboost_generate_advanced_cache_file();
		$this->flush_lionboost_htaccess();
		$this->lionboost_generate_config_file();
		$this->set_transient();
	}

	public function return_true() {
		return true;
	}

	private function lionboost_clean_domain( $before_updating = false ) {
		// Sets up the test before updating.
		if ( $before_updating ) {

			if ( isset( $this->expected['lionboost_clean_domain'] ) ) {
				$this->generateEntriesShouldExistAfter( $this->expected['lionboost_clean_domain'], 'vfs://public/wp-content/cache/lionboost/' );
				$this->lionboostCleanDomainEntriesBefore  = $this->entriesBefore;
				$this->lionboostCleanDomainShouldNotClean = $this->shouldNotClean;
			}

			return;
		}

		// Checks after updating.
		if ( isset( $this->expected['lionboost_clean_domain'] ) ) {
			$this->entriesBefore  = $this->lionboostCleanDomainEntriesBefore;
			$this->shouldNotClean = $this->lionboostCleanDomainShouldNotClean;
			$this->checkEntriesDeleted( $this->expected['lionboost_clean_domain'] );
			$this->checkShouldNotDeleteEntries( 'vfs://public/wp-content/cache/lionboost/' );
		} else {
			Functions\expect( 'lionboost_clean_domain' )->never();
		}
	}

	private function lionboost_clean_minify( $before_updating = false ) {
		// Sets up the test before updating.
		if ( $before_updating ) {

			if ( isset( $this->expected['lionboost_clean_minify'] ) ) {
				$this->entriesBefore  = [];
				$this->shouldNotClean = [];
				$this->generateEntriesShouldExistAfter( $this->expected['lionboost_clean_minify'], 'vfs://public/wp-content/cache/lionboost/' );
				$this->lionboostCleanMinifyEntriesBefore  = $this->entriesBefore;
				$this->lionboostCleanMinifyShouldNotClean = $this->shouldNotClean;
			}

			return;
		}

		// Checks after updating.
		if ( isset( $this->expected['lionboost_clean_minify'] ) ) {
			$this->entriesBefore  = $this->lionboostCleanMinifyEntriesBefore;
			$this->shouldNotClean = $this->lionboostCleanMinifyShouldNotClean;
			$this->checkEntriesDeleted( $this->expected['lionboost_clean_minify'] );
			$this->checkShouldNotDeleteEntries( 'vfs://public/wp-content/cache/lionboost/' );
		} else {
			Functions\expect( 'lionboost_clean_minify' )->never();
		}
	}

	private function flush_lionboost_htaccess( $before_updating = false ) {
		// Sets up the test before updating.
		if ( $before_updating ) {
			if ( isset( $this->expected['flush_lionboost_htaccess'] ) ) {
				Functions\expect( 'lionboost_valid_key' )->andReturn( true );
				Functions\expect( 'get_home_path' )->andReturn( 'vfs://public/' );
			}

			return;
		}

		// Checks after updating.
		if ( ! isset( $this->expected['flush_lionboost_htaccess'] ) ) {
			Functions\expect( 'flush_lionboost_htaccess' )->never();

			return;
		}

		$actual = $this->filesystem->get_contents( 'vfs://public/.htaccess' );
		foreach ( (array) $this->expected['flush_lionboost_htaccess'] as $content ) {
			$this->assertStringContainsString( $content, $actual );
		}
	}

	private function lionboost_generate_advanced_cache_file( $before_updating = false ) {
		// Sets up the test before updating.
		if ( $before_updating ) {

			$this->dicontainer->addAdvancedCache(
				$this->filesystem->getUrl( $this->config['vfs_dir'] . 'plugins/lionboost/views/cache/' ),
				$this->filesystem
			);

			if ( isset( $this->expected['lionboost_generate_advanced_cache_file'] ) ) {
				$_POST['lionboost_after_save_options'] = 1;
			}

			return;
		}

		// Checks after updating.
		if ( isset( $this->expected['lionboost_generate_advanced_cache_file'] ) ) {
			$this->assertSame(
				$this->expected['lionboost_generate_advanced_cache_file'],
				$this->filesystem->get_contents( 'vfs://public/wp-content/advanced-cache.php' )
			);
		} else {
			Functions\expect( 'lionboost_generate_advanced_cache_file' )->never();
		}
	}

	private function lionboost_generate_config_file() {
		if ( isset( $this->expected['lionboost_generate_config_file'] ) ) {
			$this->assertSame(
				$this->expected['lionboost_generate_config_file'],
				$this->filesystem->get_contents( 'vfs://public/wp-content/lionboost-config/example.org.php' )
			);
		} else {
			Functions\expect( 'lionboost_generate_config_file' )->never();
		}
	}

	private function set_transient() {
		if ( isset( $this->expected['set_transient'] ) ) {
			$this->assertEquals( '1', get_transient( 'lionboost_analytics_optin' ) );
		} else {
			Functions\expect( 'set_transient' )->with( 'lionboost_analytics_optin', 1 )->never();
		}
	}
}
