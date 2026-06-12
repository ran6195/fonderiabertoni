<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Xml\Type;

use YOOtheme\Str;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class XmlArrayType extends GenericType
{
    use ExtractsFields;
    private array $dataTypes;

    public function __construct(private string $header, private array $data, private string $prefix, array $dataTypes, private string $dataPrefix)
    {
        $this->dataTypes = $dataTypes;

        $this->getFields($this->data, $this->dataPrefix);
    }

    public function name(): string
    {
        return Str::camelCase([$this->prefix, self::encodeField($this->header)], true);
        // return self::encodeField($this->prefix . '_' . $this->header);
    }

    public function label(): string
    {
        return Str::titleCase($this->header);
    }

    public function config(): array
    {
        $fields = $this->getFields($this->data);

        return [
            'fields' => $fields,
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
        ];
    }
}
