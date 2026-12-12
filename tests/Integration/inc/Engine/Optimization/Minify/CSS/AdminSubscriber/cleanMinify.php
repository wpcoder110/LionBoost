<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\Minify\CSS\AdminSubscriber;

use LionBoost\Tests\Integration\inc\Engine\Optimization\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\Minify\CSS\AdminSubscriber::clean_minify
 *
 * @uses ::lionboost_clean_minify
 * @uses ::lionboost_direct_filesystem
 *
 * @group Optimize
 * @group Minify
 * @group AdminSubscriber
 * @group AdminOnly
 */
class Test_CleanMinify extends TestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/Minify/CSS/AdminSubscriber/cleanMinify.php';

	public function set_up() {
		self::installPreconnectExternalDomainsTable();
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'update_option_lionboost_settings', 'clean_minify' );
	}

	public function tear_down() {
		parent::tear_down();
		self::uninstallPreconnectDomainsTable();

		$this->restoreWpHook( 'update_option_lionboost_settings' );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testCleanMinify( $settings, $expected ) {
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		// Run it.
		$this->mergeExistingSettingsAndUpdate( $settings );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
