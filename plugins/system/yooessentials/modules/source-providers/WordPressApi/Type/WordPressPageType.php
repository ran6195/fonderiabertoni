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

class WordPressPageType extends WordPressPostType
{
    public const LABEL = 'Page';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Page'], true);
    }

    protected function fields(): array
    {
        return [
            'title' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Title'),
                    'filters' => ['limit', 'preserve']
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveTitle',
                ],
            ],
            'slug' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Slug')
                ],
            ],
            'type' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Type')
                ],
            ],
            'link' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL'),
                ],
            ],
            'status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Status')
                ],
            ],
            'comment_status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Comment Status')
                ],
            ],
            'ping_status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Ping Status')
                ],
            ],
            'excerpt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Excerpt'),
                    'filters' => ['limit', 'preserve']
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveExcerpt',
                ],
            ],
            'content' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Content'),
                    'filters' => ['limit', 'preserve']
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveContent',
                ],
            ],
            'menu_order' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Menu Order')
                ],
            ],
            'date' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Published'),
                    'filters' => ['date'],
                ],
            ],
            'date_gmt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Published (GMT)'),
                    'filters' => ['date'],
                ],
            ],
            'modified' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Modified'),
                    'filters' => ['date']
                ],
            ],
            'modified_gmt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Modified (GMT)'),
                    'filters' => ['date']
                ],
            ],
            'featured_media' => [
                'type' => $this->source->mediaType->name(),
                'metadata' => [
                    'label' => trans('Featured Media')
                ],
            ],
            'author' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Author'),
                ],
            ],
            'parent' => [
                'type' => $this->source->pageType->name(),
                'metadata' => [
                    'label' => trans('Parent')
                ],
            ],
            'id' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('ID')
                ],
            ],
            'field' => [
                'type' => $this->source->pageFieldsType->name(),
                'extensions' => [
                    'call' => __CLASS__ . '::resolveFields',
                ],
            ],
        ];
    }
}
