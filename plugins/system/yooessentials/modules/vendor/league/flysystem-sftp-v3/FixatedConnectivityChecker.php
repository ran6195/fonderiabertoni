<?php

declare (strict_types=1);
namespace ZOOlanders\YOOessentials\Vendor\League\Flysystem\PhpseclibV3;

use ZOOlanders\YOOessentials\Vendor\phpseclib3\Net\SFTP;
/** @internal */
class FixatedConnectivityChecker implements ConnectivityChecker
{
    /**
     * @var int
     */
    private $succeedAfter;
    /**
     * @var int
     */
    private $numberOfTimesChecked = 0;
    public function __construct(int $succeedAfter = 0)
    {
        $this->succeedAfter = $succeedAfter;
    }
    public function isConnected(SFTP $connection) : bool
    {
        if ($this->numberOfTimesChecked >= $this->succeedAfter) {
            return \true;
        }
        $this->numberOfTimesChecked++;
        return \false;
    }
}
