<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use YOOtheme\Str;
use YOOtheme\GraphQL\Type\Definition\ResolveInfo;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSource;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSourceInterface;

class WordPressPostFieldsType extends GenericType implements HasSourceInterface
{
    use HasSource;

    public const LABEL = 'Post Fields';

    public const REST_ENDPOINT = 'post';

    public function __construct(SourceInterface $source)
    {
        $this->source = $source;
    }

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'PostFields'], true);
    }

    public function config(): array
    {
        $fields = $this->resolveFields();

        if (empty($fields)) {
            $fields['_'] = [
                'type' => 'String',
                'metadata' => [
                    'label' => 'No Custom Fields Available',
                ],
            ];
        }

        return [
            'fields' => $fields,
        ];
    }

    protected function resolveFields(): array
    {
        $fields = [];

        if (!$this->source->api()) {
            return $fields;
        }

        try {
            $meta = $this->source->api()->meta(static::REST_ENDPOINT);
        } catch (\Exception $e) {
            return $fields;
        }

        foreach ($meta as $field) {
            $field = (object) $field;
            $field->multiple = $field->multiple ?? false;

            $fieldDefition = [
                'type' => 'String',
                'metadata' => [
                    'label' => $field->label,
                    'group' => $field->group,
                ],
            ];

            switch (true) {
                // skip unsupported
                case $field->type === 'icon_picker':
                    continue 2;

                case $field->type === 'link':
                    $fieldDefition['type'] = $this->source->fieldLinkType->name();

                    break;

                case $field->type === 'file':
                case $field->type === 'image':
                    $fieldDefition['type'] = $this->source->mediaType->name();

                    break;

                case $field->type === 'google_map':
                    $fieldDefition['type'] = $this->source->fieldGmapsType->name();

                    break;

                case $field->type === 'text':
                case $field->type === 'text_area':
                case $field->type === 'wysiwyg':
                    $fieldDefition['metadata']['filters'] = ['limit', 'preserve'];

                    if ($field->multiple) {
                        $fieldDefition['type'] = ['listOf' => $this->source->fieldValueType->name()];
                    }

                    break;

                case $field->type === 'time_picker':
                    $fieldDefition['metadata']['filters'] = ['time'];

                    break;

                case $field->type === 'date_picker':
                case $field->type === 'date_time_picker':
                    $fieldDefition['metadata']['filters'] = ['date'];

                    break;

                case $field->type === 'boolean':
                case $field->type === 'true_false':
                    $fieldDefition['type'] = 'Boolean';

                    break;

                case $field->type === 'number':
                case $field->type === 'integer':
                case $field->type === 'range':
                    $fieldDefition['type'] = 'Int';

                    break;

                case $field->type === 'checkbox':
                case $field->type === 'select' && $field->multiple:
                    $fieldDefition['type'] = ['listOf' => $this->source->fieldChoiceType->name()];
                    $fieldDefition['extensions'] = [
                        'call' => [
                            'func' => __CLASS__ . '::resolveChoiceMulti',
                        ]
                    ];

                    if ($field->choices ?? []) {
                        $fieldDefition['extensions']['call']['args'] = [
                            'choices' => $field->choices
                        ];
                    }

                    break;
            }

            $fields[$field->name] = $fieldDefition;
        }

        return $fields;
    }

    public static function resolveChoiceMulti(
        array $fields,
        $args = [],
        $context = '',
        ?ResolveInfo $info = null
    ) {
        $choices = $args['choices'] ?? [];
        $values = $fields[$info->fieldName] ?? [];

        return array_map(
            fn ($value) => [
                'value' => $value,
                'label' => $choices[$value] ?? $value,
            ],
            array_intersect(array_keys($choices), $values)
        );
    }
}
