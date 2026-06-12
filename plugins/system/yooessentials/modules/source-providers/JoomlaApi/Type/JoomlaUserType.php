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

class JoomlaUserType extends GenericJoomlaType
{
    public const LABEL = 'User';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'User'], true);
    }

    protected function fields(): array
    {
        return [
            'name' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Name'),
                ],
            ],
            'username' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Username'),
                ],
            ],
            'email' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Email'),
                ],
            ],
            'sendEmail' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Send Email'),
                ],
            ],
            'registerDate' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Register Date'),
                    'filters' => ['date'],
                ],
            ],
            'lastvisitDate' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Last Visit Date'),
                    'filters' => ['date'],
                ],
            ],
            'lastResetTime' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Last Reset Time'),
                    'filters' => ['time'],
                ],
            ],
            'block' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Is Blocked'),
                ],
            ],
            'resetCount' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Reset Count'),
                ],
            ],
            'group_count' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('Group Count'),
                ],
            ],
            'group_names' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Group Names'),
                ],
            ],
            'field' => [
                'type' => $this->source->userFieldsType->name(),
                'metadata' => [
                    'label' => trans('Fields'),
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveFields',
                ],
            ],
            'id' => [
                'type' => 'Int',
                'metadata' => [
                    'label' => trans('ID'),
                ],
            ],
        ];
    }

    public static function resolveFields(array $user): array
    {
        return $user;
    }
}
