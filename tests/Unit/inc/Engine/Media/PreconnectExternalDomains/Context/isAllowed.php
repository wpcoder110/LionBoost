<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Media\PreconnectExternalDomains\Context;

use Brain\Monkey\{Filters, Functions};
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Media\PreconnectExternalDomains\Context\Context;
use LionBoost\Tests\Unit\TestCase;

/**
 * @group PreconnectExternalDomains
 */
class Test_IsAllowed extends TestCase {
	private $context;

	private $options;

	public function set_up() {
		parent::set_up();
		$this->options = Mockery::mock( Options_Data::class );

		$this->context = new Context( $this->options );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		Filters\expectApplied( 'lionboost_preconnect_external_domains_optimization' )
			->andReturn( $config['filter'] );

		$this->assertSame(
			$expected,
			$this->context->is_allowed()
		);
	}
}
