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

class WordPressPostQueryType extends AbstractQueryType
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const NAME = 'post';
    public const LABEL = 'Post';
    public const DESCRIPTION = 'Single post';

    public static function getCacheKey(): string
    {
        return 'wordpress-post-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->postType->name(),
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
                                'description' => 'Unique identifier for the post.',
                                'endpoint' => 'yooessentials/source/wordpress/posts',
                                'source' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'password' => [
                                'label' => trans('Password'),
                                'description' => 'The password for the post if it is password protected.',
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
            $post = $source->api()->retrieve('posts', $id, $args);

            if ($post) {
                $post = self::resolvePostRelations($post, $source);
            }

            return $post;
        });

        return $result;
    }

    protected static function resolvePostRelations(array $post, WordPressApiSource $source): array
    {
        if (isset($post['author'])) {
            $post['author'] = $source->api()->retrieve('users', $post['author']);
        }

        if (isset($post['categories']) && is_array($post['categories'])) {
            $post['categories'] = array_map(
                fn ($category) => $source->api()->retrieve('categories', $category),
                $post['categories']
            );
        }

        if (isset($post['tags']) && is_array($post['tags'])) {
            $post['tags'] = array_map(
                fn ($tag) => $source->api()->retrieve('tags', $tag),
                $post['tags']
            );
        }

        if (isset($post['featured_media']) && $post['featured_media']) {
            $post['featured_media'] = $source->api()->retrieve('media', $post['featured_media']);
        }

        return $post;
    }
}
