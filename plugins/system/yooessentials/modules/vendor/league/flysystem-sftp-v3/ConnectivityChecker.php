<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem\PhpseclibV3;

use ZOOlanders\YOOessentials\Vendor\phpseclib3\Net\SFTP;
/** @internal */
interface ConnectivityChecker
{
    public function isConnected(SFTP $connection) : bool;
}
