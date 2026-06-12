<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla;

use Joomla\CMS\Language\Text;
use ZOOlanders\YOOessentials\Translator as TranslatorInterface;

class Translator implements TranslatorInterface
{
    public function translate(string $text): string
    {
        return Text::_($text);
    }
}
