<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Settings\Subscriber;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Engine\Admin\Settings\{Page, Subscriber};
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Admin\Settings\Subscriber::add_help_links
 *
 * @group Admin
 * @group SettingsPage
 */
class Test_AddHelpLinks extends TestCase {
	/**
	 * Tests that the Documentation link is added to the Help group.
	 *
	 * @param array $config   Test configuration.
	 * @param array $expected Expected navigation.
	 *
	 * @dataProvider configTestData
	 */
	public function testShouldAddHelpLinksToNavigation( $config, $expected ) {
		Functions\stubTranslationFunctions();
		Functions\expect( 'get_lionboost_documentation_url' )
			->once()
			->andReturn( 'https://example.org/docs/' );

		$subscriber = new Subscriber( Mockery::mock( Page::class ) );

		$this->assertSame( $expected, $subscriber->add_help_links( $config['navigation'] ) );
	}
}
