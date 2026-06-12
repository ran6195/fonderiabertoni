<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem\PhpseclibV3;

use ZOOlanders\YOOessentials\Vendor\phpseclib3\Net\SFTP;
/**
 * @method void disconnect()
 * @internal
 */
interface ConnectionProvider
{
    public function provideConnection() : SFTP;
}
