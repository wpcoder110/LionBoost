<?php
namespace LionBoost\Tests\Unit\inc\Addon\WebP\AdminSubscriber;

use Mockery;
use Brain\Monkey\Filters;
use LionBoost\Addon\WebP\AdminSubscriber;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\CDN\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Addon\Webp\AdminSubscriber::maybe_disable_setting_field
 * @group WebP
 */
class Test_MaybeDisableSettingField extends TestCase {
	private $subscriber;

	protected function setUp(): void {
		parent::setUp();

		$this->subscriber = new AdminSubscriber(
			Mockery::mock( Options_Data::class ),
			Mockery::mock( Subscriber::class ),
			Mockery::mock( Beacon::class )
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $filter, $field, $expected ) {
		Filters\expectApplied( 'lionboost_disable_webp_cache' )
			->andReturn( $filter );

		$this->assertSame(
			$expected,
			$this->subscriber->maybe_disable_setting_field( $field )
		);
	}
}
