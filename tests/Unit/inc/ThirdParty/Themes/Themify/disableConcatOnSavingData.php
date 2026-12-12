<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Themify;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\ThirdParty\Themes\Themify;


use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Filters;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Themify::disable_concat_on_saving_data
 */
class Test_disableConcatOnSavingData extends TestCase {

    /**
     * @var Themify
     */
    protected $themify;

	protected $options;

    public function set_up() {
        parent::set_up();

		$this->options = Mockery::mock(Options_Data::class);
		$this->themify = new Themify($this->options);
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		$this->options->expects()->get( 'remove_unused_css', false )->andReturn( $config['rucss_enabled'] );
		$this->assertSame($expected, $this->themify->disable_concat_on_saving_data($config['value']));
    }
}
