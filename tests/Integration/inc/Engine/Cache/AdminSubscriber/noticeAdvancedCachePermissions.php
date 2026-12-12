<?php

namespace LionBoost\Tests\Integration\inc\Engine\Cache\AdminSubscriber;

use LionBoost\Tests\Integration\AdminTestCase;

/**
 * Test class covering LionBoost\Engine\Cache\AdminSubscriber::notice_advanced_cache_permissions
 *
 * @group  AdminOnly
 * @group  AdvancedCache
 */
class Test_NoticeAdvancedCachePermissions extends AdminTestCase {
	private static $subscriber;

	public static function set_up_before_class() {
		$container        = apply_filters( 'lionboost_container', null );
		self::$subscriber = $container->get( 'admin_cache_subscriber' );
	}

	public function testShouldCheckActionIsRegistered() {
		$this->assertSame(
			10,
			has_action( 'admin_notices', [ self::$subscriber, 'notice_advanced_cache_permissions'] )
		);
	}
}
