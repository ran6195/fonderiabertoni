<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver\Filters;

use ZOOlanders\YOOessentials\Source\Resolver\QueryMode;
use ZOOlanders\YOOessentials\Util\Arr;

class InMemoryFilters extends Filters
{
    public function __construct(array $filters, protected string $mode = QueryMode::MODE_AND)
    {
        parent::__construct($filters);
    }

    public function apply(array $record): bool
    {
        if ($this->mode === QueryMode::MODE_AND) {
            return Arr::every($this->enabled(), fn (InMemoryFilter $filter) => $filter->apply($record));
        }

        return Arr::some($this->enabled(), fn (InMemoryFilter $filter) => $filter->apply($record));
    }
}
