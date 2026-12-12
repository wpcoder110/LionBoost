<?php

namespace LionBoost\Tests\phpstan\tests\Rules;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use LionBoost\Tests\phpstan\Rules\TestNamespaceMatchesPath;

class TestNamespaceMatchesPathTest extends RuleTestCase {
	private const DATA = __DIR__ . '/../data/TestNamespaceMatchesPathTest/tests/';

	protected function getRule(): Rule {
		return new TestNamespaceMatchesPath();
	}

	public function testValidShouldNotHaveErrors() {
		$this->analyse(
			[
				self::DATA . 'Unit/inc/Engine/Foo/valid.php',
				self::DATA . 'Unit/inc/3rd-party/plugins/thirdParty.php',
				self::DATA . 'Unit/TestCase.php',
			],
			[]
		);
	}

	public function testShouldHaveErrorWhenCaseDiffers() {
		$this->analyse([ self::DATA . 'Unit/inc/Engine/Foo/wrongCase.php' ], [
			[
				'Namespace "LionBoost\Tests\Unit\Inc\Engine\Foo" of LionBoost\Tests\Unit\Inc\Engine\Foo\Test_WrongCase does not match its folder: expected "LionBoost\Tests\Unit\inc\Engine\Foo".',
				5,
			],
		]);
	}

	public function testShouldHaveErrorWhenSuiteDiffers() {
		$this->analyse([ self::DATA . 'Integration/inc/Engine/Foo/unitNamespace.php' ], [
			[
				'Namespace "LionBoost\Tests\Unit\inc\Engine\Foo" of LionBoost\Tests\Unit\inc\Engine\Foo\Test_UnitNamespace does not match its folder: expected "LionBoost\Tests\Integration\inc\Engine\Foo".',
				5,
			],
		]);
	}

	public function testShouldHaveErrorWithoutNamespace() {
		$this->analyse([ self::DATA . 'Integration/inc/Engine/Foo/globalNamespace.php' ], [
			[
				'Namespace "" of Test_GlobalNamespace does not match its folder: expected "LionBoost\Tests\Integration\inc\Engine\Foo".',
				3,
			],
		]);
	}
}
