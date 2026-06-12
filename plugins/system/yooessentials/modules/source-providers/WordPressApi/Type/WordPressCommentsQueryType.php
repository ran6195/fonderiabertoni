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

class WordPressCommentsQueryType extends WordPressCommentQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'comments';
    public const LABEL = 'Comments';
    public const DESCRIPTION = 'List of comments';

    public static function getCacheKey(): string
    {
        return 'wordpress-comments-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->commentType->name()],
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
                        'after' => [
                            'type' => 'String',
                        ],
                        'author' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'author_exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'author_email' => [
                            'type' => 'String',
                        ],
                        'before' => [
                            'type' => 'String',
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
                        'parent' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'parent_exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'post' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'status' => [
                            'type' => 'String',
                        ],
                        'type' => [
                            'type' => 'String',
                        ],
                        'password' => [
                            'type' => 'String',
                        ],
                        'cache' => [
                            'type' => 'Int',
                        ],
                    ],
                    'metadata' => [
                        'group' => 'Essentials',
                        'label' => trans($this->label()),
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
                            'status' => [
                                'label' => trans('Filter by Status'),
                                'description' => 'Filter comments assigned a specific status.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/statuses',
                                'source' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'type' => [
                                'label' => trans('Filter by Type'),
                                'description' => 'Filter comments by their type. Defaults to comment type.',
                                'source' => true,
                                'attrs' => [
                                    'placeholder' => 'comment',
                                ],
                            ],
                            '_post' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter comments assigned to specific posts. Set the password if a post is password protected.',
                                'fields' => [
                                    'post' => [
                                        'label' => trans('Filter by Post'),
                                        'type' => 'yooessentials-select-dropdown-async',
                                        'endpoint' => 'yooessentials/source/wordpress/posts',
                                        'source' => true,
                                        'multi' => true,
                                        'clearable' => true,
                                        'params' => [
                                            'source_id' => $this->source->id(),
                                        ],
                                    ],
                                    'password' => [
                                        'label' => trans('Password'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            'include' => [
                                'label' => trans('Filter by ID'),
                                'description' => 'Include only these comments in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/comments',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'exclude' => [
                                'label' => trans('Filter out by ID'),
                                'description' => 'Exclude these comments from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/comments',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'parent' => [
                                'label' => trans('Filter by Parent'),
                                'description' => 'Include only comments with these parent comments in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/comments',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'parent_exclude' => [
                                'label' => trans('Filter Out by Parent'),
                                'description' => 'Exclude comments with these parent comments from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/comments',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'author' => [
                                'label' => trans('Filter by Author'),
                                'description' => 'Include only comments by these authors in the results.',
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
                                'description' => 'Exclude comments by these authors from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'author_email' => [
                                'label' => trans('Filter by Author Email'),
                                'description' => 'Include or exclude comments by their author email. Enter one or multiple values separated by commas.',
                                'source' => true,
                            ],
                            'search' => [
                                'label' => trans('Filter by Term'),
                                'description' => 'Filter by a custom string term. Matches partial terms from comment content, comment author name, email, url and IP columns.',
                                'source' => true,
                            ],
                            '_published' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter comments by published date range using ISO8601 formatted dates.',
                                'fields' => [
                                    'after' => [
                                        'label' => trans('Published After'),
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
                                'description' => 'Specify the starting comment and the maximum number of comments to display per page.',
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
                                        'default' => 'date_gmt',
                                        'options' => [
                                            trans('Published') => 'date',
                                            trans('Published GMT') => 'date_gmt',
                                            trans('Type') => 'type',
                                            trans('Post') => 'post',
                                            trans('Parent') => 'parent',
                                            trans('Include') => 'include',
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
            return $source->api()->list('comments', $args);
        });

        return $result;
    }
}
