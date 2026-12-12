<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\ImageDimensions\ImageDimensions;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Media\ImageDimensions\ImageDimensions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Media\ImageDimensions\ImageDimensions::add_option
 *
 * @group  ImageDimensions
 * @group  Media
 */
class Test_AddOption extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Media/ImageDimensions/ImageDimensions/addOption.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDoExpected( $input, $expected ){
		$options    = isset( $input['options'] )  ? $input['options']  : [];
		$dimensions = new ImageDimensions( Mockery::mock( Options_Data::class ), $this->filesystem );

		$this->assertSame(
			$expected,
			$dimensions->add_option( $options )
		);
	}
}
