<?php

/*
 * This file is part of Respect/Stringifier.
 * Copyright (c) Henrique Moody <henriquemoody@gmail.com>
 * SPDX-License-Identifier: MIT
 */
declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\Respect\Stringifier\Quoters;

use ZOOlanders\YOOessentials\Vendor\Respect\Stringifier\Quoter;
use function sprintf;
/** @internal */
final class CodeQuoter implements Quoter
{
    public function quote(string $string, int $depth) : string
    {
        if ($depth === 0) {
            return sprintf('`%s`', $string);
        }
        return $string;
    }
}
