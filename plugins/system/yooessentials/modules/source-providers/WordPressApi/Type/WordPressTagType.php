<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use function YOOtheme\trans;
use YOOtheme\Str;

class WordPressTagType extends WordPressPostType
{
    public const LABEL = 'Tag';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Tag'], true);
    }

    protected function fields(): array
    {
        return [
            'name' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Name'),
                ],
            ],
            'slug' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Slug'),
                ],
            ],
            'description' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Description'),
                    'filters' => ['limit', 'preserve'],
                ],
            ],
            'link' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL'),
                ],
            ],
            'count' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Count'),
                ],
            ],
            'taxonomy' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Taxonomy'),
                ],
            ],
            'id' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('ID')
                ],
            ],
        ];
    }
}
