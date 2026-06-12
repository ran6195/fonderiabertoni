<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\AcyMailing;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Integrations\AcyMailing\Api\AcyMailingApiInterface;

trait InteractsWithApi
{
    private ?AcyMailingApiInterface $api = null;

    public function getApiInstance(): ?AcyMailingApiInterface
    {
        if ($this->api) {
            return $this->api;
        }

        return $this->api = app(AcyMailingApiInterface::class);
    }
}
