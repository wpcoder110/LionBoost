<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Jetpack;

use LionBoost\Tests\Integration\IsolateHookTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Jetpack::add_jetpack_sitemap
 *
 * @group  Jetpack
 * @group  ThirdParty
 */
class Test_AddJetpackSitemap extends TestCase
{
	use IsolateHookTrait;

	protected $jetpack_xml_sitemap;

	public function setUp(): void
	{
		parent::setUp();
		$this->unregisterAllCallbacksExcept('lionboost_sitemap_preload_list', 'add_jetpack_sitemap');
	}

	public function tearDown(): void
	{
		$this->restoreWpHook('lionboost_first_install_options');
		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->assertSame( $expected, apply_filters( 'lionboost_sitemap_preload_list', $config['sitemaps'] ));
	}

}
