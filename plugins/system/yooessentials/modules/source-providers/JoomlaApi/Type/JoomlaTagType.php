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

class JoomlaTagType extends GenericJoomlaType
{
    public const LABEL = 'Tag';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Tag'], true);
    }

    protected function fields(): array
    {
        return [
            'title' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Title'),
                    'filters' => ['limit', 'preserve'],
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
            'published' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Published'),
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
                    'filters' => ['datetime'],
                ],
            ],
            'created_user_id' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Created By'),
                ],
            ],
            'path' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Path'),
                ],
            ],
            'editor' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Editor'),
                ],
            ],
            'parent_id' => [
                'type' => $this->source->tagType->name(),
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
        ];
    }
}
