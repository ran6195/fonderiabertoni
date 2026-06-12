<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\Type;

use function YOOtheme\trans;
use YOOtheme\Str;
use YOOtheme\GraphQL\Type\Definition\ResolveInfo;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

class JoomlaFieldsType extends GenericJoomlaType
{
    protected array $types = [];
    protected ?array $cachedFields = null;

    public function __construct(
        SourceInterface $source,
        protected string $nameSuffix = '',
        protected array $fields = [],
        protected bool $isSubType = false,
    ) {
        parent::__construct($source);
    }

    public function types(): array
    {
        $this->buildFields();

        $all = [$this];

        foreach ($this->types as $subType) {
            array_push($all, ...$subType->types());
        }

        return $all;
    }

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), $this->nameSuffix ?: 'Fields'], true);
    }

    public function label(): string
    {
        return Str::titleCase($this->nameSuffix, true);
    }

    public function config(): array
    {
        $fields = $this->buildFields();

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

    protected function buildFields(): array
    {
        if ($this->cachedFields !== null) {
            return $this->cachedFields;
        }

        $fieldDefinitions = [];

        $metaById = array_column(array_column($this->fields, 'attributes'), null, 'id');

        foreach ($this->fields as $field) {
            $field = (object) $field['attributes'];
            $field->multiple = $field->fieldparams['multiple'] ?? false;
            $field->name = Str::snakeCase($field->name);
            $fieldKey = $this->isSubType ? 'field' . $field->id : $field->name;

            $fieldDefinition = [
                'type' => 'String',
                'metadata' => [
                    'label' => $field->label,
                    'group' => $field->group_title ?? trans('Field'),
                ],
                'extensions' => [
                    'call' => [
                        'func' => __CLASS__ . '::resolve'
                    ]
                ]
            ];

            switch (true) {
                case $field->type === 'media':
                    $fieldDefinition['type'] = $this->source->mediaType->name();
                    $fieldDefinition['extensions'] = [
                        'call' => [
                            'func' => __CLASS__ . '::resolveMedia'
                        ]
                    ];

                    break;

                case $field->type === 'acfmap':
                    $fieldDefinition['type'] = ['listOf' => $this->source->fieldOsMapMarkerType->name()];
                    $fieldDefinition['extensions'] = [
                        'call' => [
                            'func' => __CLASS__ . '::resolveEncoded',
                            'args' => [
                                'fieldId' => $field->id,
                                'iterable' => true,
                            ]
                        ]
                    ];

                    break;

                case $field->type === 'list':
                case $field->type === 'radio':
                    $fieldDefinition['type'] = $this->source->fieldChoiceType->name();
                    $fieldDefinition['extensions'] = [
                        'call' => [
                            'func' => __CLASS__ . '::resolveChoices'
                        ]
                    ];

                    if ($field->multiple) {
                        $fieldDefinition['type'] = ['listOf' => $this->source->fieldChoiceType->name()];
                        $fieldDefinition['extensions']['call']['args'] = [
                            'fieldId' => $field->id,
                            'multi' => true,
                        ];
                    }

                    break;

                case $field->type === 'checkboxes':
                    $fieldDefinition['type'] = ['listOf' => $this->source->fieldChoiceType->name()];
                    $fieldDefinition['extensions'] = [
                        'call' => [
                            'func' => __CLASS__ . '::resolveChoices'
                        ]
                    ];

                    break;

                case $field->type === 'text':
                case $field->type === 'textarea':
                case $field->type === 'editor':
                    $fieldDefinition['metadata']['filters'] = ['limit', 'preserve'];

                    break;

                case $field->type === 'acftimepicker':
                    $fieldDefinition['metadata']['filters'] = ['time'];

                    break;

                case $field->type === 'calendar':
                    $fieldDefinition['metadata']['filters'] = ['date'];

                    break;

                case $field->type === 'acftruefalse':
                    $fieldDefinition['type'] = 'Boolean';

                    break;

                case $field->type === 'integer':
                    $fieldDefinition['type'] = 'Int';

                    break;

                case $field->type === 'subform':
                    if (!isset($this->types[$field->name])) {
                        $subFieldIds = array_column($field->fieldparams['options'] ?? [], 'customfield');
                        $subFieldsMeta = array_values(array_filter(
                            array_map(fn ($id) => isset($metaById[$id]) ? ['attributes' => $metaById[$id]] : null, $subFieldIds)
                        ));

                        if (empty($subFieldsMeta)) {
                            continue 2;
                        }

                        $subTypeNameSuffix = $this->nameSuffix . '_' . Str::camelCase($field->name);
                        $this->types[$field->name] = new self($this->source, $subTypeNameSuffix, $subFieldsMeta, true);
                    }

                    $subType = $this->types[$field->name];
                    $fieldDefinition['type'] = ['listOf' => $subType->name()];
                    $fieldDefinition['extensions'] = [
                        'call' => [
                            'func' => __CLASS__ . '::resolveSubform'
                        ]
                    ];

                    break;
            }

            $fieldDefinitions[$fieldKey] = $fieldDefinition;
        }

        return $this->cachedFields = $fieldDefinitions;
    }

    public static function resolve(
        array $values,
        $args = [],
        $context = '',
        ?ResolveInfo $info = null
    ) {
        return self::value($info->fieldName, $values, $args);
    }

    public static function resolveMedia(
        array $values,
        $args = [],
        $context = '',
        ?ResolveInfo $info = null
    ) {
        $value = self::value($info->fieldName, $values, $args);
        $value = is_array($value) ? $value : (self::decode($value) ?? []);

        $parts = explode('#', $value['imagefile'] ?? '');
        $meta = $parts[1] ?? null;

        $media = [
            'url' => $parts[0] ?? '',
            'alt' => $value['alt_text'] ?? '',
        ];

        if ($meta) {
            $parts = parse_url($meta);

            if (is_array($parts) && isset($parts['query'])) {
                $query = [];
                parse_str($parts['query'], $query);

                $media['width'] = $query['width'] ?? '';
                $media['height'] = $query['height'] ?? '';
            }
        }

        return $media;
    }

    public static function resolveChoices(
        array $values,
        $args = [],
        $context = '',
        ?ResolveInfo $info = null
    ) {
        $choices = self::choices($info->fieldName, $values, $args);

        if ($args['multi'] ?? false) {
            return $choices;
        }

        return $choices[0] ?? null;
    }

    public static function resolveEncoded(
        array $values,
        $args = [],
        $context = '',
        ?ResolveInfo $info = null
    ) {
        $values = self::value($info->fieldName, $values, $args);

        if ($args['iterable'] ?? false) {
            return self::decode($values) ?? [];
        }

        return self::decode($values) ?? null;
    }

    protected static function value(string $field, array $values)
    {
        return $values[$field] ?? $values[Str::snakeCase($field, '-')] ?? null;
    }

    protected static function choices(string $field, array $values, array $args = []): array
    {
        $values = self::value($field, $values, $args) ?? [];

        return array_map(
            fn ($value) => [
                'value' => $value,
                'label' => $values[$value] ?? $value,
            ],
            array_keys($values)
        );
    }

    public static function resolveSubform(
        array $values,
        $args = [],
        $context = '',
        ?ResolveInfo $info = null
    ): array {
        $value = self::value($info->fieldName, $values, $args);

        if (!$value) {
            return [];
        }

        $decoded = is_array($value) ? $value : self::decode($value);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, 'is_array'));
    }

    protected static function decode($item)
    {
        $decodedItem = json_decode((string) $item, true);

        if ($decodedItem !== null && json_last_error() === JSON_ERROR_NONE) {
            return $decodedItem;
        }

        return null;
    }
}
