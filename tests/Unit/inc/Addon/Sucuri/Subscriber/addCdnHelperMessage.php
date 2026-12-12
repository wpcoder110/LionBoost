<?php

namespace LionBoost\Tests\Unit\inc\Addon\Sucuri\Subscriber;

use Mockery;
use LionBoost\Addon\Sucuri\Subscriber;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Addon\Sucuri\Subscriber::add_cdn_helper_message
 */
class TestAddCdnHelperMessage extends TestCase {
	protected $options;
	protected $subscriber;

	public function set_up() {
		parent::set_up();

		$this->options    = Mockery::mock( Options_Data::class );
		$this->subscriber = new Subscriber( $this->options );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->options->shouldReceive('get')->with('sucury_waf_cache_sync', false)->andReturn($config['is_enabled']);
		$this->assertSame($expected, $this->subscriber->add_cdn_helper_message($config['addons']));
	}
}
