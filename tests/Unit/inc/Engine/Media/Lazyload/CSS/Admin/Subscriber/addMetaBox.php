<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\CSS\Admin\Subscriber;

use Mockery;
use LionBoost\Engine\Common\Cache\CacheInterface;
use LionBoost\Engine\Media\Lazyload\CSS\Admin\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Admin\Subscriber::add_meta_box
 */
class Test_AddMetaBox extends TestCase {
	/**
	 * @var Subscriber
	 */
	protected $subscriber;

	/**
	 * @var CacheInterface
	 */
	protected $cache;

	public function set_up() {
		parent::set_up();

		$this->cache = Mockery::mock( CacheInterface::class );

		$this->subscriber = new Subscriber( $this->cache );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->stubTranslationFunctions();
		$this->assertArrayHasKey(
			$expected,
			$this->subscriber->add_meta_box( $config['fields'] )
		);
	}
}
