<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla;

use YOOtheme\Arr;
use YOOtheme\Config;
use Joomla\CMS\Factory;
use Joomla\Registry\Registry;
use Joomla\Database\DatabaseInterface as JoomlaDatabaseInterface;
use Joomla\Database\DatabaseDriver;
use ZOOlanders\YOOessentials\AbstractDatabaseManager;
use ZOOlanders\YOOessentials\Database\Database;
use function YOOtheme\app;

class DatabaseManager extends AbstractDatabaseManager implements \ZOOlanders\YOOessentials\Database\DatabaseManager
{
    public function createDatabaseFromOptions(array $options): Database
    {
        $isExternal = $options['external'] ?? false;
        $database = $options['database'] ?? false;

        if (!$isExternal and !$database) {
            return app(Database::class);
        }

        // support for local connection with custom database
        if (!$isExternal and $database) {
            $options = Arr::pick($options, ['database']);
        }

        /** @var Config $yooconfig */
        $yooconfig = app(Config::class);

        /** @var Registry $config */
        $config = Factory::getApplication()->getConfig();

        $defaults = array_merge($yooconfig->get('yooessentials.db', []), [
            'user' => $config->get('user'),
            'password' => $config->get('password'),
        ]);

        $options = array_merge($defaults, $options);

        $driver = DatabaseDriver::getInstance($options);

        return new \ZOOlanders\YOOessentials\Joomla\Database($driver);
    }

    public function type(): string
    {
        return $this->database()->getServerType();
    }

    public function serverVersion(): string
    {
        return $this->database()->getVersion();
    }

    public function collation(): string
    {
        return $this->database()->getCollation();
    }

    public function connectionCollation(): string
    {
        return $this->database()->getConnectionCollation();
    }

    private function database(): JoomlaDatabaseInterface
    {
        return Factory::getContainer()->get(JoomlaDatabaseInterface::class);
    }
}
