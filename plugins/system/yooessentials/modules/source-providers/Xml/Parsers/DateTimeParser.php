<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Xml\Parsers;

class DateTimeParser implements XmlParser
{
    public function __construct(private readonly array $tags, private readonly string $format = 'U')
    {
    }

    public function shouldParse(string $tag, $value): bool
    {
        return in_array($tag, $this->tags);
    }

    public function parse(string $tag, $value)
    {
        return \DateTime::createFromFormat($this->format, $value);
    }
}
