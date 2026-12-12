<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\PageBuilder\Elementor;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\ThirdParty\Plugins\PageBuilder\Elementor;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\PageBuilder\Elementor::exclude_js
 *
 * @group Elementor
 * @group ThirdParty
 */
class Test_ExcludeJs extends TestCase {
	private $options;
	private $elementor;

	public function setUp(): void {
		parent::setUp();

		$this->options   = Mockery::mock( Options_Data::class );
		$this->elementor = new Elementor( $this->options, null, Mockery::mock( HTML::class ));
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->options->shouldReceive( 'get' )
			->with( 'minify_concatenate_js', false )
			->andReturn( $config['combine_js'] );

		$this->assertSame(
			$expected,
			$this->elementor->exclude_js( [] )
		);
	}
}
