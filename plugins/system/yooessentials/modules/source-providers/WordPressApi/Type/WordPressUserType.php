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

class WordPressUserType extends WordPressPostType
{
    public const LABEL = 'User';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'User'], true);
    }

    protected function fields(): array
    {
        return [
            'slug' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Slug'),
                ],
            ],
            'name' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Name'),
                ],
            ],
            'nickname' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Nickname'),
                ],
            ],
            'first_name' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('First Name'),
                ],
            ],
            'last_name' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Last Name'),
                ],
            ],
            'ip' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('IP'),
                ],
            ],
            'email' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Email'),
                ],
            ],
            'description' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Description'),
                    'filters' => ['limit', 'preserve'],
                ],
            ],
            'username' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Login Name'),
                ],
            ],
            'password' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Login Password'),
                ],
            ],
            'url' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL'),
                ],
            ],
            'link' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL as Author'),
                ],
            ],
            'locale' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Locale'),
                ],
            ],
            'registered_date' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Registered Date'),
                    'filters' => ['date'],
                ],
            ],
            'user_agent' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('User Agent'),
                ],
            ],
            // 'avatar_urls' => [
            //     'type' => 'JSON',
            //     'metadata' => [
            //         'label' => trans('Avatar URLs'),
            //         'filters' => ['limit', 'preserve'],
            //     ],
            // ],
            'id' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('ID')
                ],
            ],
        ];
    }
}
