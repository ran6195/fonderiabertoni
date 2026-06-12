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
use ZOOlanders\YOOessentials\Util;

class WordPressCommentType extends WordPressPostType
{
    public const LABEL = 'Comment';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Comment'], true);
    }

    protected function fields(): array
    {
        return [
            'content' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Content'),
                    'filters' => ['limit', 'preserve'],
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveContent',
                ],
            ],
            'date' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Date'),
                    'filters' => ['date'],
                ],
            ],
            'date_gmt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Date GMT'),
                    'filters' => ['date'],
                ],
            ],
            'link' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Link'),
                ],
            ],
            'parent' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Parent ID'),
                ],
            ],
            'post' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Post ID'),
                ],
            ],
            'status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Status'),
                ],
            ],
            'type' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Type'),
                ],
            ],
            'author' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Author'),
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveAuthor',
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

    public static function resolveAuthor(array $comment): array
    {
        return Util\Prop::filterByPrefix($comment, 'author_') ?: [];
    }
}
