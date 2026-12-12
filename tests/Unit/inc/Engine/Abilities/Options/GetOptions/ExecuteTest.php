<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Abilities\Options\GetOptions;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Abilities\Options\AllowedOptions;
use LionBoost\Engine\Abilities\Options\GetOptions;
use LionBoost\Tests\Unit\TestCase;

/**
 * Tests for LionBoost\Engine\Abilities\Options\GetOptions::execute()
 *
 * @group Abilities
 */
class ExecuteTest extends TestCase {
	/**
	 * Options_Data mock.
	 *
	 * @var Options_Data|Mockery\MockInterface
	 */
	private $options_data;

	/**
	 * AllowedOptions mock.
	 *
	 * @var AllowedOptions|Mockery\MockInterface
	 */
	private $allowed_options;

	/**
	 * Options instance under test.
	 *
	 * @var GetOptions
	 */
	private $get_options;

	/**
	 * Set up the test.
	 *
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();

		$this->options_data    = Mockery::mock( Options_Data::class );
		$this->allowed_options = Mockery::mock( AllowedOptions::class );
		$this->get_options     = new GetOptions( $this->options_data, $this->allowed_options );
	}

	/**
	 * Test execute() filters options through the allowlist.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration containing 'options' and 'allowed_keys' keys.
	 * @param array $expected Expected result array.
	 *
	 * @return void
	 */
	public function testShouldReturnExpected( array $config, array $expected ): void {
		$this->allowed_options
			->shouldReceive( 'get' )
			->once()
			->andReturn( $config['allowed_keys'] );

		$this->options_data
			->shouldReceive( 'get_options' )
			->once()
			->andReturn( $config['options'] );

		$result = $this->get_options->execute();

		$this->assertSame( $expected, $result );
	}
}
