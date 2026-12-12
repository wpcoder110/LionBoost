<?php

declare(strict_types=1);

namespace LionBoost\Dependencies\League\Container\Argument\Literal;

use LionBoost\Dependencies\League\Container\Argument\LiteralArgument;

class ArrayArgument extends LiteralArgument
{
    public function __construct(array $value)
    {
        parent::__construct($value, LiteralArgument::TYPE_ARRAY);
    }
}
