<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\Type;

use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\GraphQL\AbstractQueryType;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;
use ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\JoomlaApiSource;

class JoomlaArticleQueryType extends AbstractQueryType
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const NAME = 'article';
    public const LABEL = 'Article';
    public const DESCRIPTION = 'Single article';

    public static function getCacheKey(): string
    {
        return 'joomla-article-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->articleType->name(),
                    'args' => [
                        'id' => [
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
                                'label' => trans('Article'),
                                'type' => 'yooessentials-select-dropdown-async',
                                'description' => 'Select the article to fetch.',
                                'endpoint' => 'yooessentials/source/joomla/articles',
                                'source' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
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
        /** @var JoomlaApiSource */
        $source = self::loadSource($args, JoomlaApiSource::class);

        $id = $args['id'] ?? null;

        if (!$source || !$id) {
            return [];
        }

        $result = self::resolveFromCache($source, $args, function () use ($source, $id, $args) {
            $article = $source->api()->article($id, $args);

            if ($article) {
                $article = self::resolveArticle($article, $source);
            }

            return $article;
        });

        return $result;
    }

    protected static function resolveArticle(array $article, JoomlaApiSource $source): array
    {
        $attributes = $article['attributes'] ?? [];
        $relationships = $article['relationships'] ?? [];

        $article = [
            'tags' => [],
            'category' => []
        ] + $attributes;

        // merge yooessentials attributes (e.g. url) into article
        $article = array_merge($article, $attributes['yooessentials'] ?? []);

        // resolve created by
        $createdBy = $relationships['created_by']['data']['id'] ?? null;

        if ($createdBy) {
            $user = $source->api()->user($createdBy);
            $article['created_by'] = $user['attributes'] ?? [];
        }

        // resolve modified by
        $modifiedBy = $relationships['modified_by']['data']['id'] ?? null;

        if ($modifiedBy) {
            $user = $source->api()->user($modifiedBy);
            $article['modified_by'] = $user['attributes'] ?? [];
        }

        // resolve category
        $category = $relationships['category']['data']['id'] ?? null;

        if ($category) {
            $category = $source->api()->category($category);
            $article['category'] = $category['attributes'] ?? [];
        }

        // resolve tags
        $tags = $attributes['tags'] ?? [];

        foreach ($tags as $id => $tag) {
            $tag = $source->api()->tag($id);
            $article['tags'][] = $tag['attributes'] ?? [];
        }

        return $article;
    }
}
