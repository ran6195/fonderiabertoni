<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem\PhpseclibV3;

use ZOOlanders\YOOessentials\Vendor\League\Flysystem\FilesystemException;
use RuntimeException;
/** @internal */
class UnableToEstablishAuthenticityOfHost extends RuntimeException implements FilesystemException
{
    public static function becauseTheAuthenticityCantBeEstablished(string $host) : UnableToEstablishAuthenticityOfHost
    {
        return new UnableToEstablishAuthenticityOfHost("The authenticity of host {$host} can't be established.");
    }
}
