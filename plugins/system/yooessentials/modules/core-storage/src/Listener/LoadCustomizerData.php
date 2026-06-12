<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Storage\Listener;

use YOOtheme\Config;
use YOOtheme\Metadata;
use YOOtheme\Path;
use ZOOlanders\YOOessentials\Storage\StorageAdapterManager;

class LoadCustomizerData
{
    public Config $config;

    public function __construct(Config $config, public Metadata $metadata, public StorageAdapterManager $manager)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        $adapters = [];
        foreach ($this->manager->adapters() as $class) {
            $config = $class->metadata();
            $adapters[$config->name] = (array) $config;
        }

        $this->config->set('yooessentials.customizer.storage_adapters', $adapters);
        $this->config->addFile('customizer', Path::get('../../config/customizer.json'));
    }
}
