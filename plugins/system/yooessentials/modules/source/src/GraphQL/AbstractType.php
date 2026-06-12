<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\GraphQL;

use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

abstract class AbstractType extends GenericType implements HasSourceInterface
{
    use HasSource;

    public function __construct(SourceInterface $source)
    {
        $this->source = $source;
    }
}
