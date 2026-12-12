<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\InlineRelatedPosts;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Plugins\InlineRelatedPosts;

/**
 * Test class covering  \LionBoost\ThirdParty\Plugins\InlineRelatedPosts::exclude_inline_from_rucss
 * @group   InlineRelatedPosts
 */
class Test_ExcludeInlineFromRucss extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
        $inline_related_posts = new InlineRelatedPosts();
		$this->assertSame( $expected, $inline_related_posts->exclude_inline_from_rucss($config['excluded'] ) );
	}

}
