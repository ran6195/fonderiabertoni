<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic;

class SourceNodeTransform
{
    public function __construct(protected SourceResolverManager $resolver)
    {
    }

    public function preload(object $node, array $params)
    {
        if (($params['context'] ?? '') !== 'render') {
            return;
        }

        if (isset($node->source)) {
            $this->resolver->preload((object) $node->source, $node, $params);
        }
    }

    public function prerender(object $node, array &$params)
    {
        if (isset($node->source)) {
            $this->resolver->prerender((object) $node->source, $node, $params);
        }
    }
}
