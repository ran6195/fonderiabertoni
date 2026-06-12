<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem;

/** @internal */
interface PathNormalizer
{
    public function normalizePath(string $path) : string;
}
