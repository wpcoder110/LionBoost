<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Container\IndexedDefinitionAggregate;

use LionBoost\Dependencies\League\Container\Container;
use LionBoost\Dependencies\League\Container\Definition\Definition;
use LionBoost\Engine\Container\IndexedDefinitionAggregate;
use LionBoost\Tests\Unit\TestCase;

/**
 * @covers \LionBoost\Engine\Container\IndexedDefinitionAggregate::__construct
 *
 * @group Container
 * @group IndexedDefinitionAggregate
 */
class Test_Construct extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config ) {
		$definitions = [];

		foreach ( $config['seed'] as $seed ) {
			$definitions[] = new Definition( $seed[0], $seed[1] );
		}

		$definitions = array_merge( $definitions, $config['raw'] );

		$aggregate = new IndexedDefinitionAggregate( $definitions );
		$aggregate->setContainer( new Container() );

		$this->assertSame( $config['has'], $aggregate->has( $config['check'] ) );

		if ( null !== $config['expected_index'] ) {
			$this->assertSame( $definitions[ $config['expected_index'] ], $aggregate->getDefinition( $config['check'] ) );
		}
	}
}
