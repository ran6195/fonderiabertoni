<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver\Filters;

use ZOOlanders\YOOessentials\Source\Provider\Database\DatabaseSource;

class DatabaseFilters extends Filters
{
    public function __construct(array $filters, private readonly DatabaseSource $source)
    {
        parent::__construct($filters);
    }

    protected function createFilter(array $filter): DatabaseFilter
    {
        return new DatabaseFilter($filter, $this->source);
    }
}
