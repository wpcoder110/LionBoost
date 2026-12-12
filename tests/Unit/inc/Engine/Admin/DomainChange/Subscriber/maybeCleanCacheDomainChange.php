<?php

namespace LionBoost\Tests\Unit\inc\Engine\Admin\DomainChange\Subscriber;

use Mockery;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Admin\DomainChange\Subscriber;


use LionBoost\Engine\Common\Ajax\AjaxHandler;
use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use Brain\Monkey\Actions;
/**
 * Test class covering \LionBoost\Engine\Admin\DomainChange\Subscriber::maybe_clean_cache_domain_change
 */
class Test_maybeCleanCacheDomainChange extends TestCase {

    /**
     * @var Subscriber
     */
    protected $subscriber;

	/**
	 * @var Beacon
	 */
	protected $beacon;

	protected $ajax_handler;

	public function set_up() {
        parent::set_up();
		$this->ajax_handler = Mockery::mock(AjaxHandler::class);
		$this->beacon       = Mockery::mock(Beacon::class);

        $this->subscriber = new Subscriber($this->ajax_handler, $this->beacon);
    }

    /**
     * @dataProvider configTestData
     */
    public function testShouldDoAsExpected( $config )
    {
		Functions\when('lionboost_get_constant')->returnArg();
		Functions\when('get_option')->alias(function ($name) use ($config) {
			if('LIONBOOST_SLUG' === $name) {
				return $config['options'];
			}

			return false;
		});

		Filters\expectApplied('lionboost_configurations_changed')->andReturn($config['lionboost_configurations_changed']);

		if($config['options'] && ! $config['lionboost_configurations_changed']) {
			Actions\expectDone('lionboost_domain_options_changed');
		}

        $this->subscriber->maybe_clean_cache_domain_change();
		$this->assertTrue(true); // @phpstan-ignore-line
    }
}
