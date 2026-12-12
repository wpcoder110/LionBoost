<?php

namespace LionBoost\Tests\Unit\inc\Engine\Common\Cache\FilesystemCache;

use Mockery;
use LionBoost\Engine\Common\Cache\FilesystemCache;
use WP_Filesystem_Direct;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Common\Cache\FilesystemCache::get_root_path
 */
class Test_getRootPath extends TestCase {

    /**
     * @var string
     */
    protected $root_folder;

    /**
     * @var WP_Filesystem_Direct
     */
    protected $filesystem;

    /**
     * @var FilesystemCache
     */
    protected $filesystemcache;

    public function set_up() {
        parent::set_up();
        $this->root_folder = '/background-css/';
        $this->filesystem = Mockery::mock(WP_Filesystem_Direct::class);

        $this->filesystemcache = new FilesystemCache($this->root_folder, $this->filesystem);
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		Functions\when('lionboost_get_constant')->justReturn($config['root']);
		Functions\when('get_current_blog_id')->justReturn( 1 );
        $this->assertSame($expected, $this->filesystemcache->get_root_path());
    }
}
