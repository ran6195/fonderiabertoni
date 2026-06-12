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

class JoomlaArticleType extends GenericJoomlaType
{
    public const LABEL = 'Article';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Article'], true);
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
            'url' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL'),
                ]
            ],
            'text' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Content'),
                    'filters' => ['limit', 'preserve'],
                ],
            ],
            'created' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Created'),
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
            'publish_up' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Publish Up'),
                    'filters' => ['date'],
                ],
            ],
            'publish_down' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Publish Down'),
                    'filters' => ['date'],
                ],
            ],
            'featured' => [
                'type' => 'Boolean',
                'metadata' => [
                    'label' => trans('Featured'),
                ],
            ],
            'featured_up' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Featured Up'),
                    'filters' => ['date'],
                ],
            ],
            'featured_down' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Featured Down'),
                    'filters' => ['date'],
                ],
            ],
            'hits' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Hits'),
                ],
            ],
            'image_intro' => [
                'type' => $this->source->mediaType->name(),
                'metadata' => [
                    'label' => trans('Image Intro'),
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveImageIntro',
                ],
            ],
            'image_fulltext' => [
                'type' => $this->source->mediaType->name(),
                'metadata' => [
                    'label' => trans('Image Fulltext'),
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveImageFulltext',
                ],
            ],
            'tags' => [
                'type' => ['listOf' => $this->source->tagType->name()],
                'metadata' => [
                    'label' => trans('Tags'),
                ],
            ],
            'category' => [
                'type' => $this->source->categoryType->name(),
                'metadata' => [
                    'label' => trans('Category'),
                ],
            ],
            'created_by' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Author'),
                ],
            ],
            'id' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('ID'),
                ],
            ],
            'field' => [
                'type' => $this->source->articleFieldsType->name(),
                'metadata' => [
                    'label' => trans('Fields'),
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveFields',
                ],
            ],
        ];
    }

    public static function resolveFields(array $article): array
    {
        return $article;
    }

    public static function resolveImageIntro(array $article): array
    {
        return [
            'url' => $article['images']['image_intro'] ?? null,
            'alt' => $article['images']['image_intro_alt'] ?? null,
            'caption' => $article['images']['image_intro_caption'] ?? null,
        ];
    }

    public static function resolveImageFulltext(array $article): array
    {
        return [
            'url' => $article['images']['image_fulltext'] ?? null,
            'alt' => $article['images']['image_fulltext_alt'] ?? null,
            'caption' => $article['images']['image_fulltext_caption'] ?? null,
        ];
    }
}
