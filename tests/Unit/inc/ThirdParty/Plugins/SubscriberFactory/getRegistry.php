<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\SubscriberFactory;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\SubscriberFactory;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SubscriberFactory::get_registry
 *
 * @group  Plugins
 * @group  ThirdParty
 */
class Test_GetRegistry extends TestCase {
	/**
	 * Get_registry() returns the factory-owned plugin ids in the expected order.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $expected Expected registry ids.
	 */
	public function testShouldReturnExpectedRegistryIds( $expected ) {
		$this->assertSame( $expected, array_keys( ( new SubscriberFactory() )->get_registry() ) );
	}
}
