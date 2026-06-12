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

class JoomlaTagQueryType extends AbstractQueryType
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const NAME = 'tag';
    public const LABEL = 'Tag';
    public const DESCRIPTION = 'Single tag';

    public static function getCacheKey(): string
    {
        return 'joomla-tag-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->tagType->name(),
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
                                'label' => trans('Tag'),
                                'type' => 'yooessentials-select-dropdown-async',
                                'description' => 'Select the tag to fetch.',
                                'endpoint' => 'yooessentials/source/joomla/tags',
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
            $tag = $source->api()->tag($id, $args);

            if ($tag) {
                $tag = self::resolveTag($tag, $source);
            }

            return $tag;
        });

        return $result;
    }

    protected static function resolveTag(array $tag, JoomlaApiSource $source): array
    {
        $attributes = $tag['attributes'] ?? [];

        return $attributes;
    }
}
