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

class WordPressFieldLinkType extends GenericType
{
    public const NAME = 'WordPressFieldLink';
    public const LABEL = 'Field Link';

    public function config(): array
    {
        return [
            'fields' => [
                'title' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Text'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'url' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Url'),
                    ],
                ],
                'target' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Target'),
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
