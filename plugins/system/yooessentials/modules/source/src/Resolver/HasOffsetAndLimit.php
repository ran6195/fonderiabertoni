<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver;

trait HasOffsetAndLimit
{
    protected $limit = WithPagination::DEFAULT_LIMIT;
    protected $offset = WithPagination::DEFAULT_OFFSET;

    public function limit(int $limit): WithPagination
    {
        $this->limit = $limit;

        return $this;
    }

    public function offset(int $offset): WithPagination
    {
        $this->offset = $offset;

        return $this;
    }
}
