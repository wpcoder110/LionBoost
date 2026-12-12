<?php

namespace LionBoost\Tests\Unit\inc\Engine\Common\Ajax\AjaxHandler;

use CoquardcyrWpArticleScheduler\Dependencies\League\Plates\Template\Func;
use LionBoost\Engine\Common\Ajax\AjaxHandler;


use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\Engine\Common\Ajax\AjaxHandler::validate_referer
 */
class Test_validateReferer extends TestCase {

    /**
     * @var AjaxHandler
     */
    protected $ajaxhandler;

    public function set_up() {
        parent::set_up();

        $this->ajaxhandler = new AjaxHandler();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		Functions\expect('check_admin_referer')->with($expected['referer']);


		Functions\expect('current_user_can')->with($expected['capacity'])->andReturn($config['user_can']);

        $this->assertSame($expected['result'], $this->ajaxhandler->validate_referer($config['action'], $config['capacities']));
    }
}
