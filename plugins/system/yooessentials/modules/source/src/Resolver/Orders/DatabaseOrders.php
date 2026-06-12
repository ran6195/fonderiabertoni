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

class DatabaseOrders extends Orders
{
    public function __construct(array $orders, private readonly DatabaseSource $source)
    {
        parent::__construct($orders);
    }

    protected function createOrder(array $order): DatabaseOrder
    {
        return new DatabaseOrder($order, $this->source);
    }

    public function apply(DatabaseQuery $query): DatabaseQuery
    {
        foreach ($this->orders as $order) {
            $query = $order->apply($query);
        }

        return $query;
    }
}
