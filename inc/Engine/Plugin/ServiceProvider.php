<?php
declare(strict_types=1);

namespace LionBoost\Engine\Plugin;

use LionBoost\Dependencies\League\Container\Argument\Literal\StringArgument;
use LionBoost\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;

/**
 * Service provider for the plugin options backup.
 */
class ServiceProvider extends AbstractServiceProvider {
	/**
	 * Services provided by this service provider.
	 *
	 * @var array
	 */
	protected $provides = [
		'options_backup',
		'options_backup_subscriber',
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
	 * Registers items with the container.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->getContainer()->addShared( 'options_backup', OptionsBackup::class )
			->addArguments(
				[
					new StringArgument( LIONBOOST_CONFIG_PATH ),
					'options',
				]
			);
		$this->getContainer()->addShared( 'options_backup_subscriber', OptionsBackupSubscriber::class )
			->addArgument( 'options_backup' );
	}
}
