<?php

namespace ZOOlanders\YOOessentials\Vendor\AsyncAws\S3\Enum;

/** @internal */
final class OptionalObjectAttributes
{
    public const RESTORE_STATUS = 'RestoreStatus';
    public static function exists(string $value) : bool
    {
        return isset([self::RESTORE_STATUS => \true][$value]);
    }
}
