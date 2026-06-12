<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver\Filters;

use ZOOlanders\YOOessentials\Source\Provider\Database\DatabaseSource;

class DatabaseFilter extends Filter
{
    public const DEFAULT_OPERATOR = DatabaseOperators::EQUAL;
    public const OPERATORS = [
        'Equal to' => DatabaseOperators::EQUAL,
        'Not equal to' => DatabaseOperators::NOT_EQUAL,
        'Less than' => DatabaseOperators::LESS,
        'Greater than' => DatabaseOperators::GREATER,
        'Less than or equal to' => DatabaseOperators::LESS_OR_EQUAL,
        'Greater than or equal to' => DatabaseOperators::GREATER_OR_EQUAL,
        'Starts with' => DatabaseOperators::STARTS_WITH,
        'Ends with' => DatabaseOperators::ENDS_WITH,
        'Starts not with' => DatabaseOperators::STARTS_NOT_WITH,
        'Ends not with' => DatabaseOperators::ENDS_NOT_WITH,
        'LIKE' => DatabaseOperators::LIKE,
        'LIKE %%' => DatabaseOperators::CONTAINS,
        'Is Null' => DatabaseOperators::NULL,
        'Is not Null' => DatabaseOperators::NOT_NULL,
    ];

    public function __construct(array $config, protected DatabaseSource $source)
    {
        parent::__construct($config);
    }

    public static function operators(): array
    {
        return self::OPERATORS;
    }

    public static function defaultOperator(): string
    {
        return self::DEFAULT_OPERATOR;
    }

    public function tableAlias(): string
    {
        return $this->config('relation', $this->source->table());
    }

    public function operator(): string
    {
        $operator = $this->config('operator', static::defaultOperator());
        if (!in_array($operator, array_values(static::operators()))) {
            $operator = self::DEFAULT_OPERATOR;
        }

        return match ($operator) {
            DatabaseOperators::NULL => 'IS',
            DatabaseOperators::NOT_NULL => 'IS NOT',
            DatabaseOperators::CONTAINS, DatabaseOperators::ENDS_WITH, DatabaseOperators::STARTS_WITH => 'LIKE',
            DatabaseOperators::ENDS_NOT_WITH, DatabaseOperators::STARTS_NOT_WITH => 'NOT LIKE',
            default => $operator,
        };
    }

    public function value()
    {
        $value = $this->config('value');
        $operator = $this->config('operator');

        return match ($operator) {
            DatabaseOperators::NULL, DatabaseOperators::NOT_NULL => null,
            DatabaseOperators::CONTAINS => "%{$value}%",
            DatabaseOperators::STARTS_WITH, DatabaseOperators::STARTS_NOT_WITH => "{$value}%",
            DatabaseOperators::ENDS_WITH, DatabaseOperators::ENDS_NOT_WITH => "%{$value}",
            default => $value,
        };
    }

    public function validate(): void
    {
        if (strlen($this->field()) <= 0) {
            throw InvalidFilterException::create('Field is required', $this->config());
        }

        if (strlen($this->operator()) <= 0) {
            throw InvalidFilterException::create('Operator is required', $this->config());
        }

        if (in_array($this->config('operator'), ['null', '!null'])) {
            return;
        }

        if ($this->value() === null) {
            throw InvalidFilterException::create('Value is required for this operator', $this->config());
        }
    }
}
