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

class JoomlaCategoryType extends GenericJoomlaType
{
    public const LABEL = 'Category';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Category'], true);
    }

    protected function fields(): array
    {
        return [
            'title' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Title'),
                ],
            ],
            'alias' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Alias'),
                ],
            ],
            'description' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Description'),
                    'filters' => ['limit', 'preserve'],
                ],
            ],
            'note' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Note'),
                    'filters' => ['limit', 'preserve'],
                ],
            ],
            'published' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Is Published'),
                ],
            ],
            'access' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Access'),
                ],
            ],
            'checked_out' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Checked Out'),
                ],
            ],
            'checked_out_time' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Checked Out Time'),
                    'filters' => ['date'],
                ],
            ],
            'level' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Level'),
                ],
            ],
            'language' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Language'),
                ],
            ],
            'language_title' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Language Title'),
                ],
            ],
            'language_image' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Language Image'),
                ],
            ],
            'created_user_id' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Created By'),
                ],
            ],
            'author_name' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Created By Alias'),
                ],
            ],
            'editor' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Editor'),
                ],
            ],
            'access_level' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Access Level'),
                ],
            ],
            'count_trashed' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Count Trashed'),
                ],
            ],
            'count_unpublished' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Count Unpublished'),
                ],
            ],
            'count_published' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Count Published'),
                ],
            ],
            'count_archived' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Count Archived'),
                ],
            ],
            // 'lft' => [
            //     'type' => 'Int',
            //     'metadata' => [
            //         'label' => trans('Left'),
            //     ],
            // ],
            // 'rgt' => [
            //     'type' => 'Int',
            //     'metadata' => [
            //         'label' => trans('Right'),
            //     ],
            // ],
            'parent_id' => [
                'type' => $this->source->categoryType->name(),
                'metadata' => [
                    'label' => trans('Parent ID'),
                ],
            ],
            'id' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('ID'),
                ],
            ],
            'field' => [
                'type' => $this->source->categoryFieldsType->name(),
                'metadata' => [
                    'label' => trans('Fields'),
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveFields',
                ],
            ],
        ];
    }

    public static function resolveFields(array $category): array
    {
        return $category;
    }
}
