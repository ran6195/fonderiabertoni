<?php

/*
 * Copyright (c) Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-License-Identifier: MIT
 */
declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\Respect\Validation\Rules\Core;

use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Rules\AbstractRule;
/** @internal */
abstract class Simple extends AbstractRule
{
    public abstract function isValid(mixed $input) : bool;
    /**
     * @deprecated Calling `validate()` directly from rules is deprecated. Please use {@see Validator::isValid()} instead.
     */
    public function validate($input) : bool
    {
        return $this->isValid($input);
    }
}
