<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Listener;

use ZOOlanders\YOOessentials\Source\SourceService;

class RegisterSources
{
    public function __construct(public SourceService $sourceService)
    {
    }

    public function handle($source): void
    {
        $this->sourceService->registerSources($source);
    }
}
