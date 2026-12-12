<?php

namespace LionBoost\Tests\Unit\inc\Engine\Common\Cache\FilesystemCache;

use Brain\Monkey\Functions;
use Mockery;
use WP_Filesystem_Direct;
use LionBoost\Engine\Common\Cache\FilesystemCache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Common\Cache\FilesystemCache::clear
 */
class TestClear extends TestCase {
	protected $root_folder;
	protected $filesystem;
	protected $filesystemcache;

	public function set_up() {
		parent::set_up();
		$this->root_folder = '/background-css/';
		$this->filesystem = Mockery::mock( WP_Filesystem_Direct::class );

		$this->filesystemcache = new FilesystemCache( $this->root_folder, $this->filesystem );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		Functions\when('lionboost_get_constant')->justReturn($config['root']);
		Functions\when('get_current_blog_id')->justReturn( 1 );
		$this->filesystem->shouldReceive('exists')->with($expected['path'])->andReturn($config['exists']);
		$this->configureDirDelete($config, $expected);
		$this->assertSame($expected['output'], $this->filesystemcache->clear());
	}

	protected function configureDirDelete( $config, $expected ) {
		if(! $config['exists'] ) {
			return;
		}
		Functions\expect('lionboost_rrmdir')->andReturn($expected['path'], [], $this->filesystem);
	}
}
