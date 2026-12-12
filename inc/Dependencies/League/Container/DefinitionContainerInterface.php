<?php

declare(strict_types=1);

namespace LionBoost\Dependencies\League\Container;

use LionBoost\Dependencies\League\Container\Definition\DefinitionInterface;
use LionBoost\Dependencies\League\Container\Inflector\InflectorInterface;
use LionBoost\Dependencies\League\Container\ServiceProvider\ServiceProviderInterface;
use LionBoost\Dependencies\Psr\Container\ContainerInterface;

interface DefinitionContainerInterface extends ContainerInterface
{
    public function add(string $id, $concrete = null): DefinitionInterface;
    public function addServiceProvider(ServiceProviderInterface $provider): self;
    public function addShared(string $id, $concrete = null): DefinitionInterface;
    public function extend(string $id): DefinitionInterface;
    public function getNew($id);
    public function inflector(string $type, ?callable $callback = null): InflectorInterface;
}
