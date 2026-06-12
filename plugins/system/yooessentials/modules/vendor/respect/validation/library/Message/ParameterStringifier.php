<?php

/*
 * Copyright (c) Alexandre Gomes Gaigalas <alganet@gmail.com>
 * SPDX-License-Identifier: MIT
 */
declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\Respect\Validation\Message;

/** @internal */
interface ParameterStringifier
{
    /**
     * @param mixed $value
     */
    public function stringify(string $name, $value) : string;
}
