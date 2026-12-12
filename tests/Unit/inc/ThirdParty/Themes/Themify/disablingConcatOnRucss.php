<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Themify;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\ThirdParty\Themes\Themify;
use Brain\Monkey\Functions;

use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Themify::disabling_concat_on_rucss
 */
class Test_disablingConcatOnRucss extends TestCase {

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
    public function testShouldDoAsExpected( $config, $expected )
    {
		if($config['same_rucss']) {
			Functions\expect('themify_get_data')->never();
			Functions\expect('themify_set_data')->never();
		} else {
			Functions\expect('themify_get_data')->andReturn($config['value']);
			Functions\expect('themify_set_data')->with($expected['value']);
		}

		Functions\when('lionboost_has_constant')->justReturn($config['has_constant']);


		$this->themify->disabling_concat_on_rucss( $config['old_configurations'], $config['new_configurations'] );

		$this->assertTrue(true); // @phpstan-ignore-line
    }
}
