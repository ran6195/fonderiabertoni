<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Icon;

class IconTransform
{
    public function __construct(protected IconLoader $loader)
    {
    }

    public function __invoke(object $node, array $params): void
    {
        foreach ($this->loader->retrieveIcons($node, $params['type']) as $icon) {
            $this->loader->loadIcon($icon);
        }
    }
}
