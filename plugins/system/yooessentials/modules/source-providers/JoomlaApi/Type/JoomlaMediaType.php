<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\Type;

use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class JoomlaMediaType extends GenericType
{
    public const NAME = 'JoomlaMedia';
    public const LABEL = 'Media';

    public function config(): array
    {
        return [
            'fields' => [
                'url' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('URL'),
                    ],
                ],
                'alt' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Alt Text'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'caption' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Caption'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'width' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Width'),
                    ],
                ],
                'height' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Height'),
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
