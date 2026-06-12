<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use YOOtheme\Str;
use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class WordPressFieldGmapsType extends GenericType
{
    public const NAME = 'WordPressFieldGoogleMaps';
    public const LABEL = 'Field Google Maps';

    public function config(): array
    {
        $props = [
            'address',
            'coordinates',
            'zoom',
            'place_id',
            'street_number',
            'street_name',
            'street_name_short',
            'city',
            'state',
            'state_short',
            'post_code',
            'country',
            'country_short',
        ];

        $fields = [];

        foreach ($props as $prop) {
            $fields[$prop] = [
                'type' => 'String',
                'metadata' => [
                    'label' => trans(Str::titleCase(str_replace('_', ' ', $prop))),
                ],
            ];

            if (method_exists(__CLASS__, $prop)) {
                $fields[$prop]['extensions']['call'] = __CLASS__ . "::{$prop}";
            }
        }

        return [
            'fields' => $fields,
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
        ];
    }

    public static function coordinates($field)
    {
        return isset($field['lat'], $field['lng']) ? "{$field['lat']},{$field['lng']}" : '';
    }
}
