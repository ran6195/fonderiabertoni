<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Listener;

use YOOtheme\Path;
use YOOtheme\Config;
use YOOtheme\Metadata;

class LoadCustomizerData
{
    public Config $config;

    public function __construct(Config $config, public Metadata $metadata)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        $this->config->addFile('customizer', Path::get('../../config/customizer.json'));
        $this->config->addFile('yooessentials.form.fields', Path::get('../../config/builder.json'));

        $this->metadata->set('script:yooessentials-form', [
            'src' => '~yooessentials_url/modules/form/yooessentials-form.min.js',
            'defer' => true,
        ]);
    }
}
