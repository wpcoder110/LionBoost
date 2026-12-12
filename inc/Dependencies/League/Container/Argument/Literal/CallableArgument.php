<?php

declare(strict_types=1);

namespace LionBoost\Dependencies\League\Container\Argument\Literal;

use LionBoost\Dependencies\League\Container\Argument\LiteralArgument;

class CallableArgument extends LiteralArgument
{
    public function __construct(callable $value)
    {
        parent::__construct($value, LiteralArgument::TYPE_CALLABLE);
    }
}
