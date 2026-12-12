<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\I18n\TranslatePress;

use LionBoost\ThirdParty\Plugins\I18n\TranslatePress;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\I18n\TranslatePress::get_home_url_for_lang
 * @group TranslatePress
 */
class Test_GetHomeUrlForLang extends TestCase {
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
    public function testShouldReturnAsExpected( $home_url, $lang, $expected ) {
        $this->assertSame(
			$expected,
			$this->translatepress->get_home_url_for_lang( $home_url, $lang )
		);
    }
}
