<?php

namespace LionBoost\Tests\Unit\inc\Engine\Common\ExtractCSS\Subscriber;

use LionBoost\Engine\Common\ExtractCSS\Subscriber;


use LionBoost\Logger\Logger;
use LionBoost\Tests\Unit\HasLoggerTrait;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Common\ExtractCSS\Subscriber::extract_css_files_from_html
 */
class Test_extractCssFilesFromHtml extends TestCase {

	use HasLoggerTrait;

    /**
     * @var Subscriber
     */
    protected $subscriber;

    public function set_up() {
        parent::set_up();

        $this->subscriber = new Subscriber();
		$this->set_logger($this->subscriber);
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldReturnAsExpected( $config, $expected )
    {
        $this->assertSame($expected, $this->subscriber->extract_css_files_from_html($config['data']));
    }
}
