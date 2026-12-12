<?php
declare(strict_types=1);

namespace LionBoost\ServiceProvider;

use LionBoost\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;
use LionBoost\Admin\Options_Data;

/**
 * Service provider for the LionBoost options
 */
class Options extends AbstractServiceProvider {
	/**
	 * Array of services provided by this service provider
	 *
	 * @var array
	 */
	protected $provides = [
		'options',
	];

	/**
	 * Check if the service provider provides a specific service.
	 *
	 * @param string $id The id of the service.
	 *
	 * @return bool
	 */
	public function provides( string $id ): bool {
		return in_array( $id, $this->provides, true );
	}

	/**
	 * Registers the option array in the container
	 *
	 * @return void
	 */
	public function register(): void {
		$this->getContainer()->add( 'options', Options_Data::class )
			->addArgument( $this->getContainer()->get( 'options_api' )->get( 'settings', [] ) );
	}
}
