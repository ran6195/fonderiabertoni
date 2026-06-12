<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver;

use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

abstract class AbstractResolver implements SourceResolver, WithPagination
{
    use HasOffsetAndLimit, HasFilterAndOrderConditions;

    public function __construct(protected SourceInterface $source, array $args = [], array $root = [])
    {
        $this->fromArgs($args, $root);
    }

    public function source(): SourceInterface
    {
        return $this->source;
    }
}
