<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber;

use Brain\Monkey\Functions;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber;
use LionBoost\Tests\Unit\TestCase;
use Mockery;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber::serve_cache_empty_cart
 * @group WooCommerce
 * @group ThirdParty
 */
class Test_ServeCacheEmptyCart extends TestCase {
	private $subscriber;

	public function setUp() : void {
		parent::setUp();

		$this->subscriber = new WooCommerceSubscriber( Mockery::mock( HTML::class ) );
	}

	public function tearDown() : void {
		parent::tearDown();

		unset( $_GET['wc-ajax'] );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( isset( $config['wc-ajax'] ) ) {
			$_GET['wc-ajax'] = $config['wc-ajax'];
		}

		Functions\when( 'lionboost_bypass' )->justReturn( $config['bypass'] );

		if ( ! $expected ) {
			$this->assertNull( $this->subscriber->serve_cache_empty_cart() );
		}
	}
}
