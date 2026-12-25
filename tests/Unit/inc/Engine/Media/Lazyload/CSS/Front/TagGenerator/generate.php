<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\CSS\Front\TagGenerator;

use LionBoost\Engine\Media\Lazyload\CSS\Front\TagGenerator;


use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Front\TagGenerator::generate
 */
class Test_generate extends TestCase {

    /**
     * @var TagGenerator
     */
    protected $taggenerator;

    public function set_up() {
        parent::set_up();

        $this->taggenerator = new TagGenerator();
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
        \Brain\Monkey\Functions\when( 'esc_attr' )->alias( 'htmlspecialchars' );
        $tags = $this->taggenerator->generate( $config['mapping'], $config['loaded'] );
        $this->assertStringNotContainsString( '<script', $tags );
        $this->assertStringContainsString( $config['loaded'][0]['style'], $tags );
        $this->assertSame( 1, preg_match( '/data-lionboost-pairs="([^"]+)"/', $tags, $match ) );
        $this->assertSame( array_slice( $config['mapping'], 1 ), json_decode( html_entity_decode( $match[1] ), true ) );

    }
}
