<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\I18n\TranslatePress;

use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Plugins\I18n\TranslatePress;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\I18n\TranslatePress::is_translatepress
 * @group TranslatePress
 */
class Test_IsTranslatepress extends TestCase {
    /**
     * @var TranslatePress
     */
    protected $translatepress;

    protected function setUp(): void {
        parent::setUp();

        $this->translatepress = new TranslatePress();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $identifier, $expected ) {
		Functions\when( 'trp_get_languages' )->justReturn( $config['languages'] );

        $this->assertSame(
			$expected,
			$this->translatepress->is_translatepress( $identifier )
		);
    }
}
