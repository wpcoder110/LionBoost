<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\Minify\AdminSubscriber;

use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\Minify\AdminSubscriber::clean_minify_all
 *
 * @uses ::lionboost_clean_minify
 * @uses ::lionboost_direct_filesystem
 *
 * @group Optimize
 * @group Minify
 * @group AdminSubscriber
 * @group AdminOnly
 */
class Test_CleanMinifyAll extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/Minify/AdminSubscriber/cleanMinifyAll.php';

	private $minify_js;
	private $minify_css;

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'switch_theme', 'clean_minify_all' );
	}

	public function tear_down() {
		remove_filter( 'pre_get_lionboost_option_minify_js', [ $this, 'set_minify_js' ] );
		remove_filter( 'pre_get_lionboost_option_minify_css', [ $this, 'set_minify_css' ] );

		$this->restoreWpHook( 'switch_theme' );

		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testCleanMinifyAll( $option, $expected ) {
		$this->minify_js  = $option['minify_js'];
		$this->minify_css = $option['minify_css'];

		add_filter( 'pre_get_lionboost_option_minify_js', [ $this, 'set_minify_js' ] );
		add_filter( 'pre_get_lionboost_option_minify_css', [ $this, 'set_minify_css' ] );

		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		switch_theme( 'twentynineteen/style.css' );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}

	public function set_minify_js() {
		return $this->minify_js;
	}

	public function set_minify_css() {
		return $this->minify_css;
	}
}
