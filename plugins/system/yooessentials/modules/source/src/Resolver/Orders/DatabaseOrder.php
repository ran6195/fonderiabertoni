<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver\Orders;

use ZOOlanders\YOOessentials\Database\DatabaseQuery;
use ZOOlanders\YOOessentials\Source\Provider\Database\DatabaseSource;

class DatabaseOrder extends Order
{
    public function __construct(array $config, protected DatabaseSource $source)
    {
        parent::__construct($config);
    }

    public function tableAlias(): string
    {
        return $this->config('table', $this->source->table());
    }

    public function apply(DatabaseQuery $query): DatabaseQuery
    {
        $field = $this->source->db()->quoteNameStr([$this->tableAlias(), $this->field()]);

        return $query->orderBy($field, $this->direction());
    }
}
