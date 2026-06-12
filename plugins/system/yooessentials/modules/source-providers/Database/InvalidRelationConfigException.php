<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Database;

use RuntimeException;

class InvalidRelationConfigException extends RuntimeException
{
    public function __construct(string $message, protected array $config = [])
    {
        $message = "Invalid Relation configuration: $message.";

        parent::__construct($message, 400);
    }

    public function getConfig(): array
    {
        return $this->config;
    }
}
