<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla\Listener;

use YOOtheme\Config;
use YOOtheme\Metadata;
use ZOOlanders\YOOessentials\Debug\Logger;

class PrintLogger
{
    public Config $config;

    public function __construct(Config $config, public Metadata $metadata)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        if ($this->config->get('app.isCustomizer')) {
            $this->metadata->set('script:yooesslogs', sprintf('window.$yooesslogs = %s', json_encode(Logger::$loggers)), [
                'data-preview' => 'diff'
            ]);
        }
    }
}
