<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\CSS\Front\FileResolver;

use LionBoost\Engine\Media\Lazyload\CSS\Front\FileResolver;


use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Front\FileResolver::resolve
 */
class Test_resolve extends TestCase {

    /**
     * @var FileResolver
     */
    protected $fileresolver;

    public function set_up() {
        parent::set_up();

        $this->fileresolver = new FileResolver();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
		Functions\expect('lionboost_url_to_path')->with($expected['stripped_url'], PHP_URL_HOST)->andReturn($config['path']);
        $this->assertSame($expected['output'], $this->fileresolver->resolve($config['url']));
    }
}
