<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\Lazyload\CSS\Admin\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Admin\Subscriber::add_option_safemode
 * @group AdminOnly
 */
class Test_addOptionSafemode extends TestCase {

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
        $this->assertSame($expected, apply_filters('lionboost_safe_mode_reset_options', $config['options']));
    }
}
