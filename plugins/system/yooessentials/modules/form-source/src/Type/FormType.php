<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Source\Type;

use function YOOtheme\app;
use YOOtheme\Builder;
use YOOtheme\Str;
use YOOtheme\GraphQL\Type\Definition\ResolveInfo;

class FormType
{
    public const NAME = 'YooessentialsForm';
    public const LABEL = 'Form';

    public static function config(array $controls): array
    {
        /** @var Builder $builder */
        $builder = app(Builder::class);

        $fields = [];
        foreach ($controls as $control) {
            $name = $control['props']['name'] ?? $control['props']['control_name'] ?? '';
            $label = $control['props']['label'] ?? $control['props']['control_label'] ?? '';
            $multiple = $control['props']['multiple'] ?? $control['props']['control_multiple'] ?? false;

            $type = $builder->getType($control['type']);

            if (!$name || !$type || !$type->submittable) {
                continue;
            }

            $isListOf = $type->container || $multiple;
            $fieldType = 'String';

            if ($type->name === 'yooessentials_form_upload') {
                $fieldType = FormFileType::NAME;
            }

            if (self::isOptionType($type->name)) {
                $fieldType = FormOptionType::NAME;
            }

            $fields[Str::camelCase($name)] = [
                'type' => $isListOf ? ['listOf' => $fieldType] : $fieldType,
                'metadata' => [
                    'label' => $label ?: Str::titleCase(str_replace('_', ' ', $name)),
                    'es_field_meta' => ['control' => $name],
                    'filters' => array_values(array_filter([
                        Str::contains($type->name, 'date') ? 'date' : null,
                        Str::contains($type->name, 'text') ? 'limit' : null,
                    ])),
                ],
                'extensions' => [
                    'call' => [
                        'func' => __CLASS__ . '::resolveValue',
                        'args' => ['control' => $control],
                    ],
                ],
            ];
        }

        return [
            'fields' => $fields,
            'metadata' => [
                'type' => true,
                'label' => self::LABEL,
            ],
        ];
    }

    public static function resolveValue(array $data, array $args = [], $context = '', ?ResolveInfo $info = null)
    {
        $value = $data[$info->fieldName] ?? null;

        if ($value === null) {
            return null;
        }

        $type = $args['control']['type'] ?? null;

        if (self::isOptionType($type) && isset($args['control']['options'])) {
            $lookup = fn ($v) => self::findOption($args['control']['options'], $v);

            return is_array($value) ? array_map($lookup, $value) : $lookup($value);
        }

        return $value;
    }

    private static function isOptionType($type): bool
    {
        return in_array($type, ['yooessentials_form_select', 'yooessentials_form_checkbox', 'yooessentials_form_radio']);
    }

    private static function findOption(array $options, $value): array
    {
        foreach ($options as $option) {
            if (($option['value'] ?? null) === $value) {
                return [
                    'value' => $value,
                    'text' => $option['text'] ?? $value,
                ];
            }
        }

        return [
            'value' => $value,
            'text' => $value,
        ];
    }
}
