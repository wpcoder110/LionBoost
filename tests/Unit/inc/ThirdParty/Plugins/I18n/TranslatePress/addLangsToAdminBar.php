<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\I18n\TranslatePress;

use LionBoost\ThirdParty\Plugins\I18n\TranslatePress;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\I18n\TranslatePress::add_langs_to_admin_bar
 * @group TranslatePress
 */
class Test_AddLangsToAdminBar extends TestCase {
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
    public function testShouldReturnAsExpected( $langlinks, $expected ) {
        $this->assertSame(
			$expected,
			$this->translatepress->add_langs_to_admin_bar( $langlinks )
		);
    }
}
