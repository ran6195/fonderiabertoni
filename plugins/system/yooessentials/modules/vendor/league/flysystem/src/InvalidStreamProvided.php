<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem;

use InvalidArgumentException as BaseInvalidArgumentException;
/** @internal */
class InvalidStreamProvided extends BaseInvalidArgumentException implements FilesystemException
{
}
