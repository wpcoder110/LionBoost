<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber;


use LionBoost\Tests\Integration\TestCase;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Ecommerce\WooCommerceSubscriber::reformat_shop_url_for_preload
 * @group WooCommerce
 * @group ThirdParty
 * @group WithWoo
 */
class Test_ReformatShopUrlForPreload extends TestCase
{
	use WooTrait;

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		Functions\when('get_post_type_archive_link')->justReturn($config['post_type_link']);
		$this->assertSame($expected, apply_filters( 'after_lionboost_clean_post_urls', $config['urls'], $config['post'] ));
	}
}
