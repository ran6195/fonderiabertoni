<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem\Ftp;

/** @internal */
interface ConnectivityChecker
{
    /**
     * @param resource $connection
     */
    public function isConnected($connection) : bool;
}
