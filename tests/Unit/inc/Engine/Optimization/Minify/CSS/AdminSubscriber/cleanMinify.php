<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\Minify\CSS\AdminSubscriber;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;
use LionBoost\Engine\Optimization\Minify\CSS\AdminSubscriber;

/**
 * Test class covering \LionBoost\Engine\Optimization\Minify\CSS\AdminSubscriber::clean_minify
 * @uses   ::lionboost_clean_minify
 * @uses   ::lionboost_direct_filesystem
 *
 * @group  Optimize
 * @group  Minify
 * @group  AdminSubscriber
 */
class Test_LionBoostCleanMinify extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/Minify/CSS/AdminSubscriber/cleanMinify.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testCleanMinify( $settings, $expected ) {
		if ( ! empty( $expected['cleaned'] ) ) {
			Functions\expect( 'lionboost_clean_minify' )
				->once()
				->with( 'css' );
		} else {
			Functions\expect( 'lionboost_clean_minify' )->never();
		}

		$subcriber = new AdminSubscriber();
		$subcriber->clean_minify( $this->config['settings'], $settings );
	}
}
