<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\Provider\WordPressApi\WordPressApiSource;

class WordPressMediaItemsQueryType extends WordPressMediaItemQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'mediaItems';
    public const LABEL = 'Media Items';
    public const DESCRIPTION = 'List of media';

    public static function getCacheKey(): string
    {
        return 'wordpress-media-items-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->mediaType->name()],
                    'args' => [
                        'context' => [
                            'type' => 'String',
                        ],
                        'page' => [
                            'type' => 'Int',
                        ],
                        'per_page' => [
                            'type' => 'Int',
                        ],
                        'search' => [
                            'type' => 'String',
                        ],
                        'search_columns' => [
                            'type' => 'String',
                        ],
                        'before' => [
                            'type' => 'String',
                        ],
                        'after' => [
                            'type' => 'String',
                        ],
                        'modified_before' => [
                            'type' => 'String',
                        ],
                        'modified_after' => [
                            'type' => 'String',
                        ],
                        'author' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'author_exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'include' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'offset' => [
                            'type' => 'Int',
                        ],
                        'order' => [
                            'type' => 'String',
                        ],
                        'orderby' => [
                            'type' => 'String',
                        ],
                        'slug' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'status' => [
                            'type' => 'String',
                        ],
                        'parent' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'parent_exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'media_type' => [
                            'type' => 'String',
                        ],
                        'mime_type' => [
                            'type' => 'String',
                        ],
                        'cache' => [
                            'type' => 'Int',
                        ],
                    ],
                    'metadata' => [
                        'group' => 'Essentials',
                        'label' => $this->label(),
                        'description' => $this->description(),
                        'fields' => [
                            'context' => [
                                'label' => trans('Context'),
                                'description' => 'Scope under which the request is made; determines fields present in response.',
                                'type' => 'yooessentials-select-dropdown',
                                'source' => true,
                                'default' => 'view',
                                'options' => [
                                    trans('View') => 'view',
                                    trans('Embed') => 'embed',
                                    trans('Edit') => 'edit',
                                ],
                            ],
                            'slug' => [
                                'label' => trans('Filter by Slug'),
                                'description' => 'Filter media items by slug. Enter one or multiple values separated by commas.',
                                'source' => true,
                            ],
                            'media_type' => [
                                'label' => trans('Filter by Media Type'),
                                'type' => 'select',
                                'description' => 'Filter media items by their media type.',
                                'source' => true,
                                'options' => [
                                    '' => null,
                                    trans('Text') => 'text',
                                    trans('Image') => 'image',
                                    trans('Video') => 'video',
                                    trans('Audio') => 'audio',
                                    trans('Application') => 'application',
                                ],
                            ],
                            'mime_type' => [
                                'label' => trans('Filter by MIME Type'),
                                'description' => 'Filter media items by their MIME type (e.g., image/jpeg, video/mp4).',
                                'source' => true,
                            ],
                            'include' => [
                                'label' => trans('Filter by ID'),
                                'description' => 'Include only these media items in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/media',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'exclude' => [
                                'label' => trans('Filter out by ID'),
                                'description' => 'Exclude these media items from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/media',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'author' => [
                                'label' => trans('Filter by Author'),
                                'description' => 'Include only media items by these authors in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'author_exclude' => [
                                'label' => trans('Filter Out by Author'),
                                'description' => 'Exclude media items by these authors from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'parent' => [
                                'label' => trans('Filter by Parent'),
                                'description' => 'Include only media items attached to these posts in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/posts',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'parent_exclude' => [
                                'label' => trans('Filter Out by Parent'),
                                'description' => 'Exclude media items attached to these posts from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/posts',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            '_search' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter by a custom string term. Matches partial terms in the media title, excerpt, and content columns.',
                                'fields' => [
                                    'search' => [
                                        'label' => trans('Filter by Term'),
                                        'source' => true,
                                    ],
                                    'search_columns' => [
                                        'label' => trans('Columns'),
                                        'source' => true,
                                    ],
                                ]
                            ],
                            '_uploaded_between' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter media items by upload date range using ISO8601 formatted dates.',
                                'fields' => [
                                    'after' => [
                                        'label' => trans('Uploaded After'),
                                        'source' => true,
                                    ],
                                    'before' => [
                                        'label' => trans('Before'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            '_offset_limit' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting media item and the maximum number of media items to display per page.',
                                'fields' => [
                                    'offset' => [
                                        'label' => trans('Start'),
                                        'type' => 'yooessentials-number',
                                        'source' => true,
                                        'modifier' => 1,
                                        'default' => self::RECORDS_OFFSET,
                                        'attrs' => [
                                            'min' => 0,
                                            'placeholder' => self::RECORDS_OFFSET,
                                        ],
                                    ],
                                    'per_page' => [
                                        'label' => trans('Quantity'),
                                        'type' => 'yooessentials-number',
                                        'source' => true,
                                        'default' => self::RECORDS_LIMIT,
                                        'attrs' => [
                                            'min' => 1,
                                            'placeholder' => self::RECORDS_LIMIT,
                                        ],
                                    ],
                                ],
                            ],
                            'page' => [
                                'label' => trans('Page'),
                                'type' => 'yooessentials-number',
                                'description' => 'Specify the page number to display.',
                                'source' => true,
                                'default' => 1,
                                'attrs' => [
                                    'min' => 1,
                                    'placeholder' => 1,
                                ],
                            ],
                            '_order' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the field to sort by and the direction, ascending or descending.',
                                'fields' => [
                                    'orderby' => [
                                        'label' => trans('Order By'),
                                        'type' => 'select',
                                        'default' => 'date',
                                        'options' => [
                                            trans('Title') => 'title',
                                            trans('Slug') => 'slug',
                                            trans('Published') => 'date',
                                            trans('Modified') => 'modified',
                                            trans('Author') => 'author',
                                            trans('Parent') => 'parent',
                                            trans('Include') => 'include',
                                            trans('Include Slug') => 'include_slug',
                                            trans('Relevance') => 'relevance',
                                            trans('ID') => 'id',
                                        ],
                                    ],
                                    'order' => [
                                        'label' => trans('Direction'),
                                        'type' => 'select',
                                        'default' => 'desc',
                                        'options' => [
                                            trans('Ascending') => 'asc',
                                            trans('Descending') => 'desc',
                                        ],
                                    ],
                                ],
                            ],
                            'cache' => $this->cacheField(),
                        ],
                    ],
                    'extensions' => [
                        'call' => [
                            'func' => __CLASS__ . '::resolve',
                            'args' => [
                                'source_id' => $this->source->id(),
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function resolve($root, array $args)
    {
        /** @var WordPressApiSource */
        $source = self::loadSource($args, WordPressApiSource::class);

        if (!$source) {
            return [];
        }

        $result = self::resolveFromCache($source, $args, function () use ($source, $args) {
            $media = $source->api()->list('media', $args);

            foreach ($media as &$item) {
                $item = self::resolveMediaRelations($item, $source);
            }

            return $media;
        });

        return $result;
    }
}
