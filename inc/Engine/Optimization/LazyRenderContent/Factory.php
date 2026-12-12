<?php

declare(strict_types=1);

namespace LionBoost\Engine\Optimization\LazyRenderContent;

use LionBoost\Engine\Common\Database\QueryInterface;
use LionBoost\Engine\Common\Database\TableInterface;
use LionBoost\Engine\Common\PerformanceHints\Cron\CronTrait;
use LionBoost\Engine\Common\PerformanceHints\FactoryInterface;
use LionBoost\Engine\Common\PerformanceHints\AJAX\ControllerInterface as AjaxControllerInterface;
use LionBoost\Engine\Common\PerformanceHints\Frontend\ControllerInterface as FrontendControllerInterface;
use LionBoost\Engine\Common\Context\ContextInterface;

class Factory implements FactoryInterface {
	use CronTrait;

	/**
	 * Ajax Controller instance.
	 *
	 * @var AjaxControllerInterface
	 */
	protected $ajax_controller;

	/**
	 * Frontend Controller instance.
	 *
	 * @var FrontendControllerInterface
	 */
	protected $frontend_controller;

	/**
	 * Table instance.
	 *
	 * @var TableInterface
	 */
	protected $table;

	/**
	 * Queries instance.
	 *
	 * @var QueryInterface
	 */
	protected $queries;

	/**
	 * Context instance.
	 *
	 * @var ContextInterface
	 */
	protected $context;

	/**
	 * Instantiate the class.
	 *
	 * @param ContextInterface            $context LRC Context instance.
	 * @param TableInterface              $table LRC Table instance.
	 * @param QueryInterface              $queries LRC Queries instance.
	 * @param AjaxControllerInterface     $ajax_controller LRC AJAX Controller instance.
	 * @param FrontendControllerInterface $frontend_controller LRC Frontend Controller instance.
	 */
	public function __construct( ContextInterface $context, TableInterface $table, QueryInterface $queries, AjaxControllerInterface $ajax_controller, FrontendControllerInterface $frontend_controller ) {
		$this->context             = $context;
		$this->table               = $table;
		$this->queries             = $queries;
		$this->ajax_controller     = $ajax_controller;
		$this->frontend_controller = $frontend_controller;
	}

	/**
	 * Provides an Ajax controller object.
	 *
	 * @return AjaxControllerInterface
	 */
	public function get_ajax_controller(): AjaxControllerInterface {
		return $this->ajax_controller;
	}

	/**
	 * Provides a Frontend object.
	 *
	 * @return FrontendControllerInterface
	 */
	public function get_frontend_controller(): FrontendControllerInterface {
		return $this->frontend_controller;
	}

	/**
	 * Provides a Table object.
	 *
	 * @return TableInterface
	 */
	public function table(): TableInterface {
		return $this->table;
	}

	/**
	 * Provides a Queries object.
	 *
	 * @return QueryInterface
	 */
	public function queries(): QueryInterface {
		// Defines the interval for deletion and returns Queries object.
		return $this->deletion_interval( 'lionboost_lrc_cleanup_interval' );
	}

	/**
	 * Provides a Context object.
	 *
	 * @return ContextInterface
	 */
	public function get_context(): ContextInterface {
		return $this->context;
	}
}
