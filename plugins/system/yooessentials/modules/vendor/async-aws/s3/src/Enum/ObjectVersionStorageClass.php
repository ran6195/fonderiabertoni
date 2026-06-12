<?php

namespace ZOOlanders\YOOessentials\Vendor\AsyncAws\S3\Enum;

/** @internal */
final class ObjectVersionStorageClass
{
    public const STANDARD = 'STANDARD';
    public static function exists(string $value) : bool
    {
        return isset([self::STANDARD => \true][$value]);
    }
}
