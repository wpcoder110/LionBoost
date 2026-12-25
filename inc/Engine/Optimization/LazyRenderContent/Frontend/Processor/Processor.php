<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\LazyRenderContent\Frontend\Processor;

class Processor {
	/**
	 * The processor to use.
	 *
	 * @var ProcessorInterface
	 */
	private $processor;

	/**
	 * Set the processor to use.
	 *
	 * @param string $processor The processor to use.
	 *
	 * @return void
	 */
	public function set_processor( $processor ): void {
		$this->processor = 'regex' === $processor || ! extension_loaded( 'dom' ) ? new Regex() : new Dom();
	}

	/**
	 * Get the processor.
	 *
	 * @return ProcessorInterface
	 */
	public function get_processor(): ProcessorInterface {
		return $this->processor;
	}
}
