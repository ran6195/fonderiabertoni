<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem;

/** @internal */
class UnableToCheckDirectoryExistence extends UnableToCheckExistence
{
    public function operation() : string
    {
        return FilesystemOperationFailed::OPERATION_DIRECTORY_EXISTS;
    }
}
