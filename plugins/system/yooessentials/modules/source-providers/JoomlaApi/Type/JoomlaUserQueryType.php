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

class JoomlaUserQueryType extends AbstractQueryType
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const NAME = 'user';
    public const LABEL = 'User';
    public const DESCRIPTION = 'Single user';

    public static function getCacheKey(): string
    {
        return 'joomla-user-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->userType->name(),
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
                                'label' => trans('User'),
                                'type' => 'yooessentials-select-dropdown-async',
                                'description' => 'Select the user to fetch.',
                                'endpoint' => 'yooessentials/source/joomla/users',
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
            $user = $source->api()->user($id, $args);

            if ($user) {
                $user = self::resolveUser($user, $source);
            }

            return $user;
        });

        return $result;
    }

    protected static function resolveUser(array $user, JoomlaApiSource $source): array
    {
        $attributes = $user['attributes'] ?? [];

        return $attributes;
    }
}
