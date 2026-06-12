<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use YOOtheme\Str;

class WordPressPageFieldsType extends WordPressPostFieldsType
{
    public const LABEL = 'Page Fields';

    public const REST_ENDPOINT = 'page';

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'PageFields'], true);
    }
}
