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

class WordPressFieldChoiceType extends GenericType
{
    public const NAME = 'WordPressFieldChoice';
    public const LABEL = 'Field Choice';

    public function config(): array
    {
        return [
            'fields' => [
                'label' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Label'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'value' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Value'),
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
