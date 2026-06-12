<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\GraphQL\AbstractQueryType;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;
use ZOOlanders\YOOessentials\Source\Provider\WordPressApi\WordPressApiSource;

class WordPressCommentQueryType extends AbstractQueryType
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const NAME = 'comment';
    public const LABEL = 'Comment';
    public const DESCRIPTION = 'Single comment';

    public static function getCacheKey(): string
    {
        return 'wordpress-comment-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->commentType->name(),
                    'args' => [
                        'id' => [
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
                        'label' => $this->label(),
                        'description' => $this->description(),
                        'fields' => [
                            'id' => [
                                'label' => trans('ID'),
                                'type' => 'yooessentials-select-dropdown-async',
                                'description' => 'Unique identifier for the comment.',
                                'endpoint' => 'yooessentials/source/wordpress/comments',
                                'source' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'password' => [
                                'label' => trans('Password'),
                                'description' => 'The password for the parent post of the comment if it is password protected.',
                                'source' => true,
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

        $id = $args['id'] ?? null;

        if (!$source || !$id) {
            return [];
        }

        $result = self::resolveFromCache($source, $args, function () use ($source, $id, $args) {
            return $source->api()->retrieve('comments', $id, $args);
        });

        return $result;
    }
}
