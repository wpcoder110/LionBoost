<?php

namespace LionBoost\Tests\Unit\inc\Engine\Common\Cache\FilesystemCache;

use Brain\Monkey\Functions;
use Mockery;
use WP_Filesystem_Direct;
use LionBoost\Engine\Common\Cache\FilesystemCache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Common\Cache\FilesystemCache::get
 */
class TestGet extends TestCase {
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
		Functions\expect('get_lionboost_parse_url')->with($expected['url'])->andReturn($config['parsed_url']);
		Functions\when('lionboost_get_constant')->justReturn($config['root']);
		Functions\when('home_url')->justReturn($config['home_url']);
		Functions\when('get_current_blog_id')->justReturn( 1 );

		if ( null === $expected['path'] ) {
			$this->filesystem->shouldNotReceive('exists');
			$this->filesystem->shouldNotReceive('get_contents');
		} else {
			$this->filesystem->shouldReceive('exists')->with($expected['path'])->andReturn($config['exists']);
		}

		if($config['exists']) {
			$this->filesystem->shouldReceive('get_contents')->with($expected['path'])->andReturn($config['content']);
		}

		$this->assertSame($expected['output'], $this->filesystemcache->get($config['key'], $config['default']));
	}
}
