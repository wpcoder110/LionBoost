<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber;

use LionBoost\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber;
use Mockery;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber::clean_cache_after_store_visibility_change
 */
class Test_cleanCacheAfterStoreVisibilityChange extends TestCase {

	/**
	 * @var WooCommerceSubscriber
	 */
	protected $subscriber;

	public function set_up() {
		parent::set_up();

		$this->subscriber = new WooCommerceSubscriber( Mockery::mock( HTML::class ) );
	}

	public function testClearsCacheWhenComingSoonIsTurnedOff() {
		Functions\expect( 'lionboost_clean_domain' )->once();

		$this->assertTrue( $this->subscriber->clean_cache_after_store_visibility_change( 'yes', 'no' ) );
	}

	public function testClearsCacheWhenComingSoonIsTurnedOn() {
		Functions\expect( 'lionboost_clean_domain' )->once();

		$this->assertTrue( $this->subscriber->clean_cache_after_store_visibility_change( 'no', 'yes' ) );
	}

	public function testDoesNothingWhenValueIsUnchanged() {
		Functions\expect( 'lionboost_clean_domain' )->never();

		$this->assertFalse( $this->subscriber->clean_cache_after_store_visibility_change( 'no', 'no' ) );
	}
}
