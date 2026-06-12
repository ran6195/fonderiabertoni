<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\AbstractQueryType;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\GooglePlacesSource;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;

class GooglePlaceQueryType extends AbstractQueryType
{
    use CachesResolvedSourceData, LoadsSourceFromArgs;

    public const NAME = 'google-place';
    public const LABEL = 'Place';
    public const DESCRIPTION = 'Place general data';

    public static function getCacheKey(): string
    {
        return 'google-place';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => GooglePlaceType::NAME,

                    'args' => [
                        'cache' => [
                            'type' => 'Int',
                        ],
                    ],

                    'metadata' => [
                        'group' => 'Essentials',
                        'label' => $this->label(),
                        'description' => $this->description(),
                        'fields' => [
                            'cache' => $this->cacheField(),
                        ],
                    ],

                    'extensions' => [
                        'call' => [
                            'func' => static::class . '::resolve',
                            'args' => [
                                'source_id' => $this->source->id(),
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function resolve($root, array $args): array
    {
        /** @var GooglePlacesSource */
        $source = self::loadSource($args, GooglePlacesSource::class);

        if (!$source || !$source->placeId) {
            return [];
        }

        return self::resolveFromCache($source, $args, function () use ($source) {
            return $source->api()->place($source->placeId);
        });
    }
}
