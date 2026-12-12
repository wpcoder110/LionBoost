<?php

namespace LionBoost\Tests\Unit\inc\Engine\Cache\PurgeActionsSubscriber;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Engine\Cache\{PurgeActionsSubscriber,Purge};
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering LionBoost\Engine\Cache\PurgeActionsSubscriber::on_update
 */
class Test_onUpdate extends TestCase {
	private $subscriber;

	public function setUp(): void {
		parent::setUp();

		Functions\stubTranslationFunctions();

		$this->subscriber = new PurgeActionsSubscriber(
			Mockery::mock( Options_Data::class ),
			Mockery::mock( Purge::class )
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config )
	{
		Functions\expect( 'lionboost_generate_advanced_cache_file' )->once();

		$this->subscriber->on_update( $config['new_version'], $config['old_version'] );
	}
}
