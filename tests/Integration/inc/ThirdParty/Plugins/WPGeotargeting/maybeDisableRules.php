<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\WPGeotargeting;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\WPGeotargeting::maybe_disable_rules
 * @group WPGeotargeting
 */
class Test_maybeDisableRules extends TestCase {

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
        $this->assertSame($expected, apply_filters('geot/pass_basic_rules', $config['bool'], $config['opts'], $config['current_url']));
    }
}
