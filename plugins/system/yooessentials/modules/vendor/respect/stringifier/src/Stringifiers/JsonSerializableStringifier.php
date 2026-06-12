<?php

/*
 * This file is part of Respect/Stringifier.
 * Copyright (c) Henrique Moody <henriquemoody@gmail.com>
 * SPDX-License-Identifier: MIT
 */
declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\Respect\Stringifier\Stringifiers;

use JsonSerializable;
use ZOOlanders\YOOessentials\Vendor\Respect\Stringifier\Quoter;
use ZOOlanders\YOOessentials\Vendor\Respect\Stringifier\Stringifier;
use function sprintf;
/** @internal */
final class JsonSerializableStringifier implements Stringifier
{
    public function __construct(private readonly Stringifier $stringifier, private readonly Quoter $quoter)
    {
    }
    public function stringify(mixed $raw, int $depth) : ?string
    {
        if (!$raw instanceof JsonSerializable) {
            return null;
        }
        return $this->quoter->quote(sprintf('[json-serializable] (%s: %s)', $raw::class, $this->stringifier->stringify($raw->jsonSerialize(), $depth + 1)), $depth);
    }
}
