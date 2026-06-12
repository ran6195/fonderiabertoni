<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class WordPressWidgetType extends GenericType
{
    public const NAME = 'WordPressWidget';
    public const LABEL = 'Widget';

    public function config(): array
    {
        return [
            'fields' => [
                'id_base' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Type'),
                    ],
                ],
                'sidebar' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Sidebar'),
                    ],
                ],
                'rendered' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Rendered'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'id' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('ID')
                    ],
                ],
            ],
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
        ];
    }
}
