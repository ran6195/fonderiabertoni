<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Listener;

use YOOtheme\Builder\Source;
use YOOtheme\Config;
use YOOtheme\Path;

class PrintSourceSchema
{
    public function __construct(protected Config $config)
    {
    }

    /**
     * @param Source $source
     */
    public function handle($source): void
    {
        if (
            !$this->config->get('app.isCustomizer')
        ) {
            return;
        }

        $dir = Path::get('~/media/yooessentials');
        $file = "{$dir}/source-schema.gql";
        $content = $source->printSchema();

        file_put_contents($file, $content);
    }
}
