<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Source\Type;

class FormOptionType
{
    public const NAME = 'YooessentialsFormOption';
    public const LABEL = 'Option';

    public static function config(): array
    {
        return [
            'fields' => [
                'value' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Value',
                    ],
                ],
                'text' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Text',
                    ]
                ],
            ],
            'metadata' => [
                'type' => true,
                'label' => self::LABEL
            ],
        ];
    }
}
