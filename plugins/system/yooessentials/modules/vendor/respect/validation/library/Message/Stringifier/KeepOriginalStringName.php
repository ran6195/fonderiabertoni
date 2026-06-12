<?php

/*
 * Copyright (c) Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-License-Identifier: MIT
 */
declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\Respect\Validation\Message\Stringifier;

use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Message\ParameterStringifier;
use function is_string;
use function ZOOlanders\YOOessentials\Vendor\Respect\Stringifier\stringify;
/** @internal */
final class KeepOriginalStringName implements ParameterStringifier
{
    /**
     * {@inheritDoc}
     */
    public function stringify(string $name, $value) : string
    {
        if ($name === 'name' && is_string($value)) {
            return $value;
        }
        return stringify($value);
    }
}
