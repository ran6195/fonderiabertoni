<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition;

use function YOOtheme\app;
use YOOtheme\Container;

class ConditionRuleLoader
{
    public function __invoke(Container $container, array $configs)
    {
        $container->extend(ConditionManager::class, static function (ConditionManager $manager) use ($configs) {
            foreach ($configs as $classFiles) {
                foreach ($classFiles as $className => $rules) {
                    foreach ((array) $rules as $rule) {
                        $data = app()->config->loadFile($rule);
                        $manager->addRule($data['name'], new $className($data));
                    }
                }
            }
        });
    }
}
