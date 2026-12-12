<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\CSS\Front\RuleFormatter;

use LionBoost\Engine\Media\Lazyload\CSS\Front\RuleFormatter;


use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Front\RuleFormatter::format
 */
class Test_format extends TestCase {

    /**
     * @var RuleFormatter
     */
    protected $ruleformatter;

    public function set_up() {
        parent::set_up();

        $this->ruleformatter = new RuleFormatter();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
        $this->assertSame($expected, $this->ruleformatter->format($config['css'], $config['data']));
    }
}
