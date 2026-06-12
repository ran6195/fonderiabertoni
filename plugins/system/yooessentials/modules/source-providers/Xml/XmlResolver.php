<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Xml;

use ZOOlanders\YOOessentials\Source\HasDynamicFields;

class XmlResolver
{
    use HasDynamicFields;

    public function __construct(protected XmlSourceFile $source, array $args = [], array $root = [])
    {
    }

    public function resolve(): array
    {
        $data = $this->source->xml()->toArray();

        return $this->encodeFieldName($data);
    }

    private function encodeFieldName(array $data): array
    {
        $fields = [];
        foreach ($data as $header => $field) {
            if (is_array($field)) {
                $field = $this->encodeFieldName($field);
            }

            if (is_numeric($header)) {
                $fields[$header] = $field;

                continue;
            }

            $fields[self::encodeField($header)] = $field;
        }

        return $fields;
    }

    public function source(): XmlSourceFile
    {
        return $this->source;
    }
}
