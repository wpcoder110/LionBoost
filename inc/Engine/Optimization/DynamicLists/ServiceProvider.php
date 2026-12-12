<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\DynamicLists;

use LionBoost\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager as DefaultListsDataManager;
use LionBoost\Engine\Optimization\DynamicLists\DelayJSLists\DataManager as DelayJSListsDataManager;
use LionBoost\Engine\Optimization\DynamicLists\IncompatiblePluginsLists\DataManager as IncompatiblePluginsListsDataManager;

/**
 * Service provider for the LionBoost DynamicLists
 */
class ServiceProvider extends AbstractServiceProvider {
	/**
	 * Array of services provided by this service provider
	 *
	 * @var array
	 */
	protected $provides = [
		'dynamic_lists_defaultlists_data_manager',
		'dynamic_lists_delayjslists_data_manager',
		'dynamic_lists_incompatible_plugins_lists_data_manager',
		'dynamic_lists',
		'dynamic_lists_subscriber',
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
		$this->getContainer()->add( 'dynamic_lists_defaultlists_data_manager', DefaultListsDataManager::class );
		$this->getContainer()->add( 'dynamic_lists_delayjslists_data_manager', DelayJSListsDataManager::class );
		$this->getContainer()->add( 'dynamic_lists_incompatible_plugins_lists_data_manager', IncompatiblePluginsListsDataManager::class )
			->addArgument( 'options' );

		$providers = [
			'defaultlists'         =>
				(object) [
					'data_manager' => $this->getContainer()->get( 'dynamic_lists_defaultlists_data_manager' ),
				],
			'delayjslists'         =>
				(object) [
					'data_manager' => $this->getContainer()->get( 'dynamic_lists_delayjslists_data_manager' ),
				],
			'incompatible_plugins' =>
				(object) [
					'data_manager' => $this->getContainer()->get( 'dynamic_lists_incompatible_plugins_lists_data_manager' ),
					'clear_cache'  => false,
				],
		];

		$this->getContainer()->add( 'dynamic_lists', DynamicLists::class )
			->addArguments(
				[
					$providers,
					'template_path',
					'beacon',
				]
			);
		$this->getContainer()->addShared( 'dynamic_lists_subscriber', Subscriber::class )
			->addArgument( 'dynamic_lists' );
	}
}
