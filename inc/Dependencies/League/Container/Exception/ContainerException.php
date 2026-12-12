<?php

declare(strict_types=1);

namespace LionBoost\Dependencies\League\Container\Exception;

use LionBoost\Dependencies\Psr\Container\ContainerExceptionInterface;
use RuntimeException;

class ContainerException extends RuntimeException implements ContainerExceptionInterface
{
}
