<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic;

interface SourceResolverInterface
{
    public function setManager(SourceResolverManager $manager): self;

    public function preload(object $source, object $node, array $params): void;

    public function prerender(object $source, object $node, array $params): void;

    public function resolve(object $source, object $node, array $params): mixed;
}
