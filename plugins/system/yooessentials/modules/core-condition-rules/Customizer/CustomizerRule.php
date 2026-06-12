<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Customizer;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Condition\ConditionRule;

class CustomizerRule extends ConditionRule
{
    public function resolveProps(object $props, object $node): object
    {
        return $props;
    }

    public function resolve($props, $node): bool
    {
        return app()->config->get('app.isCustomizer', false);
    }
}
