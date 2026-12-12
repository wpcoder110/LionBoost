<?php

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Controller\CheckExcludedTrait;

use Mockery;
use LionBoost\Engine\Preload\Controller\CheckExcludedTrait;
use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Functions;

class Test_AddCacheRejectUriToExcluded extends TestCase
{
	protected $trait;

	protected function setUp(): void
	{
		parent::setUp();
		$this->trait = Mockery::mock(CheckExcludedTrait::class)->makePartial();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		Functions\expect('get_lionboost_option')->with('cache_reject_uri', [])->andReturn($config['option_excluded_urls']);
		Functions\expect('get_lionboost_cache_reject_uri')->andReturn($config['excluded_urls']);
		$this->assertSame($expected, $this->trait->add_cache_reject_uri_to_excluded($config['regexes']));
	}
}
