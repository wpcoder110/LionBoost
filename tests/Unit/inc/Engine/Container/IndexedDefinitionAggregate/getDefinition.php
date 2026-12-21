<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Container\IndexedDefinitionAggregate;

use LionBoost\Dependencies\League\Container\Container;
use LionBoost\Dependencies\League\Container\Exception\NotFoundException;
use LionBoost\Engine\Container\IndexedDefinitionAggregate;
use LionBoost\Tests\Unit\TestCase;

/**
 * @covers \LionBoost\Engine\Container\IndexedDefinitionAggregate::getDefinition
 *
 * @group Container
 * @group IndexedDefinitionAggregate
 */
class Test_GetDefinition extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config ) {
		\Brain\Monkey\Functions\stubEscapeFunctions();
		$aggregate = new IndexedDefinitionAggregate();
		$container = new Container( $aggregate );

		$added = null !== $config['add'] ? $aggregate->add( $config['add'], 'Concrete' ) : null;

		if ( $config['exception'] ) {
			$this->expectException( NotFoundException::class );
			$this->expectExceptionMessage( $config['message'] );
		}

		$result = $aggregate->getDefinition( $config['get'] );

		$this->assertSame( $added, $result );
		$this->assertSame( $container, $result->getContainer() );
	}
}
