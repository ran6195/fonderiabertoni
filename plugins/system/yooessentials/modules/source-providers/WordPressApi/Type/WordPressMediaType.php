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

class WordPressMediaType extends WordPressPostType
{
    public const LABEL = 'Media';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Media'], true);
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
                'extensions' => [
                    'call' => __CLASS__ . '::resolveTitle',
                ],
            ],
            'slug' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Slug'),
                ],
            ],
            'type' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Type'),
                ],
            ],
            'link' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL'),
                ],
            ],
            'source_url' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Source URL'),
                ],
            ],
            'status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Status'),
                ],
            ],
            'alt_text' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Alt Text'),
                    'filters' => ['limit', 'preserve'],
                ],
            ],
            'media_type' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Media Type'),
                ],
            ],
            'mime_type' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('MIME Type'),
                ],
            ],
            'comment_status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Comment Status'),
                ],
            ],
            'ping_status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Ping Status'),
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
                    'filters' => ['date'],
                ],
            ],
            'modified_gmt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Modified (GMT)'),
                    'filters' => ['date'],
                ],
            ],
            'author' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Author'),
                ],
            ],
            'id' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('ID'),
                ],
            ],
        ];
    }
}
