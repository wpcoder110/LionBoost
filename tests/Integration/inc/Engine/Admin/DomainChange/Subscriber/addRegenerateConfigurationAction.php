<?php

namespace LionBoost\Tests\Integration\inc\Engine\Admin\DomainChange\Subscriber;

use LionBoost\Tests\Integration\TestCase;
use Brain\Monkey\Functions;
/**
 * Test class covering \LionBoost\Engine\Admin\DomainChange\Subscriber::add_regenerate_configuration_action
 */
class Test_addRegenerateConfigurationAction extends TestCase {

    /**
     * @dataProvider configTestData
	 * @group AdminOnly
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		if(key_exists('action', $config['args']) && 'regenerate_configuration' == $config['args']['action']) {
			Functions\expect('wp_nonce_url')->with($config['admin_url'], 'lionboost_regenerate_configuration')->andReturn($config['nonce']);
		}
		$this->assertSame($expected, apply_filters('lionboost_notice_args', $config['args']));
    }
}
