<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver\Filters;

use ZOOlanders\YOOessentials\Source\Resolver\ExtractsRecordValue;

class InMemoryFilter extends Filter
{
    use ExtractsRecordValue;

    protected const OPERATORS = [
        'Equal to' => InMemoryOperators::EQUAL,
        'Not equal to' => InMemoryOperators::NOT_EQUAL,
        'Less than' => InMemoryOperators::LESS,
        'Greater than' => InMemoryOperators::GREATER,
        'Less than or equal to' => InMemoryOperators::LESS_OR_EQUAL,
        'Greater than or equal to' => InMemoryOperators::GREATER_OR_EQUAL,
        'Contains' => InMemoryOperators::CONTAINS,
        'Starts with' => InMemoryOperators::STARTS_WITH,
        'Ends with' => InMemoryOperators::ENDS_WITH,
        'Starts not with' => InMemoryOperators::STARTS_NOT_WITH,
        'Ends not with' => InMemoryOperators::ENDS_NOT_WITH,
        'Is empty' => InMemoryOperators::EMPTY,
        'Is not empty' => InMemoryOperators::NOT_EMPTY,
    ];

    public const DEFAULT_OPERATOR = InMemoryOperators::EQUAL;

    public static function operators(): array
    {
        return self::OPERATORS;
    }

    public static function defaultOperator(): string
    {
        return self::DEFAULT_OPERATOR;
    }

    public function __invoke(array $record): bool
    {
        return $this->apply($record);
    }

    public function apply(array $record): bool
    {
        $value = self::extractRecordValue($this->field(), $record);

        return match ($this->operator()) {
            InMemoryOperators::EMPTY => empty($value),
            InMemoryOperators::NOT_EMPTY => !empty($value),
            InMemoryOperators::EQUAL => $this->value() == $value,
            InMemoryOperators::NOT_EQUAL => $this->value() != $value,
            InMemoryOperators::LESS => $this->value() < $value,
            InMemoryOperators::GREATER => $this->value() > $value,
            InMemoryOperators::LESS_OR_EQUAL => $this->value() <= $value,
            InMemoryOperators::GREATER_OR_EQUAL => $this->value() >= $value,
            InMemoryOperators::STARTS_WITH => $this->startsWith($value),
            InMemoryOperators::ENDS_WITH => $this->endsWith($value),
            InMemoryOperators::STARTS_NOT_WITH => !$this->startsWith($value),
            InMemoryOperators::ENDS_NOT_WITH => !$this->endsWith($value),
            default => stripos((string) $value, (string) $this->value()) !== false,
        };
    }

    private function startsWith(string $value): bool
    {
        return stripos($value, (string) $this->value()) === 0;
    }

    private function endsWith(string $value): bool
    {
        return stripos($value, (string) $this->value()) === strlen($value) - strlen((string) $this->value());
    }
}
