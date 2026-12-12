<?php

namespace LionBoost\Tests\Unit\inc\Engine\Cache\PurgeActionsSubscriber;

use Mockery;
use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use WPMedia\PHPUnit\Unit\TestCase;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Cache\Purge;
use LionBoost\Engine\Cache\PurgeActionsSubscriber;

/**
 * Test class covering \LionBoost\Engine\Cache\PurgeActionsSubscriber::purge_user_cache
 * @group  purge_actions
 */
class Test_PurgeUserCache extends TestCase {
	private $options;
	private $subscriber;

	public function setUp() : void {
		parent::setUp();

		$this->options    = Mockery::mock( Options_Data::class );
		$this->subscriber = new PurgeActionsSubscriber( $this->options, Mockery::mock( Purge::class ) );
	}

	public function testShouldNotPurgeUserCacheWhenUserCacheDisabled() {
		Functions\expect( 'lionboost_clean_user' )->never();

		$this->options->shouldReceive( 'get' )
			->with( 'cache_logged_user', 0 )
			->andReturn( 0 );

		$this->subscriber->purge_user_cache( 1 );
	}

	public function testShoulNotPurgeUserCacheWhenCommonUserCacheEnabled() {
		Filters\expectApplied( 'lionboost_common_cache_logged_users' )
			->once()
			->andReturn( true );
		Functions\expect( 'lionboost_clean_user' )->never();

		$this->options->shouldReceive( 'get' )
			->with( 'cache_logged_user', 0 )
			->andReturn( 1 );

		$this->subscriber->purge_user_cache( 1 );
	}

	public function testShouldPurgeCacheForUserID1() {
		Functions\expect( 'lionboost_clean_user' )
			->once()
			->with( 1 );

		$this->options->shouldReceive( 'get' )
			->with( 'cache_logged_user', 0 )
			->andReturn( 1 );

		$this->subscriber->purge_user_cache( 1 );
	}
}
