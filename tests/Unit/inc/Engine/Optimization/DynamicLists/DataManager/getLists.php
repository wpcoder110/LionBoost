<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DynamicLists\DataManager;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\DataManager::get_lists
 *
 * @group DynamicLists
 */
class test_GetLists extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/DynamicLists/DataManager/getLists.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpected( $transient, $fallback, $expected ) {
		$data_manager = new DataManager();

		Functions\when( 'get_transient' )->justReturn( $transient );

		if ( true === $fallback ) {
			$this->filesystem->delete( $this->filesystem->getUrl( 'wp-content/lionboost-config/dynamic-lists.json' ) );
			$this->assertFalse( $this->filesystem->exists( $this->filesystem->getUrl( 'wp-content/lionboost-config/dynamic-lists.json' ) ) );
		}

		if ( false === $transient ) {
			Functions\expect( 'set_transient' )
				->once()
				->with( 'lionboost_dynamic_lists', Mockery::type( 'object' ), WEEK_IN_SECONDS );
		}

		$this->assertEquals(
			$expected,
			$data_manager->get_lists()
		);

		if ( true === $fallback ) {
			// The bundled list is read in place; no copy is written to the config folder.
			$this->assertFalse( $this->filesystem->exists( $this->filesystem->getUrl( 'wp-content/lionboost-config/dynamic-lists.json' ) ) );
		}
	}
}
