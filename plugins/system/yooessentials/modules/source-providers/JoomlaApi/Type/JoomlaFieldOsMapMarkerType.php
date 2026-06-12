<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\Type;

use YOOtheme\Str;
use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class JoomlaFieldOsMapMarkerType extends GenericType
{
    public const NAME = 'JoomlaFieldOsMapMarker';
    public const LABEL = 'OpenStreetMap Marker';

    public function config(): array
    {
        $props = [
            'label',
            'description',
            'address',
            'latitude',
            'longitude',
            'coordinates',
            'id',
        ];

        $fields = [];

        foreach ($props as $prop) {
            $fields[$prop] = [
                'type' => 'String',
                'metadata' => [
                    'label' => trans(Str::titleCase(str_replace('_', ' ', $prop))),
                ],
            ];

            if (method_exists(__CLASS__, 'resolve' . Str::titleCase($prop))) {
                $fields[$prop]['extensions']['call'] = __CLASS__ . '::resolve' . Str::titleCase($prop);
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

    public static function resolveCoordinates($field)
    {
        return isset($field['latitude'], $field['longitude']) ? "{$field['latitude']},{$field['longitude']}" : '';
    }
}
