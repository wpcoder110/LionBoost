<?php

namespace LionBoost\Tests\Unit;

use LionBoost\Tests\StubTrait;
use LionBoost\Tests\VirtualFilesystemTrait;
use WPMedia\PHPUnit\Unit\VirtualFilesystemTestCase;

abstract class FilesystemTestCase extends VirtualFilesystemTestCase {
	use StubTrait;
	use VirtualFilesystemTrait;

	protected function setUp(): void {
		parent::setUp();

		$this->initDefaultStructure();
		$this->init();

		$this->stubLionBoostGetConstant();
		$this->stubWpNormalizePath();
		$this->redefineLionBoostDirectFilesystem();
	}
}
