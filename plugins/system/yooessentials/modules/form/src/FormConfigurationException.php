<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use Exception;

class FormConfigurationException extends Exception
{
    public function __construct(
        string $message,
        private ?string $title = null
    ) {
        parent::__construct($message);
    }

    public function title(): ?string
    {
        return $this->title;
    }
}
