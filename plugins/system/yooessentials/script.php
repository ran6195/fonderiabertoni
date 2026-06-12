<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

defined('_JEXEC') or die();

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;
use Joomla\Plugin\System\YOOessentials\Helper;

// The namespace autoloader may not yet be registered during install preflight,
// so we require the helper manually as a fallback.
if (!class_exists(Helper::class)) {
    require_once __DIR__ . '/src/Helper.php';
}

final class YooessentialsInstallerScript implements InstallerScriptInterface
{
    private InstallerAdapter $adapter;
    private DatabaseInterface $database;

    public function preflight(string $type, InstallerAdapter $adapter): bool
    {
        if (!in_array($type, ['install', 'update'])) {
            return true;
        }

        try {
            Helper::validatePlatform();
        } catch (RuntimeException $e) {
            Helper::adminNotice($e->getMessage());

            return false;
        }

        // prevent downgrade
        if ($this->isPremiumInstalled() && !$this->isPremiumBeingInstalled($adapter)) {
            Helper::adminNotice(
                'Essentials plugin downgrade has been prevented. Please uninstall Essentials before trying to downgrade to the free version.'
            );

            return false;
        }

        $this->relocateIcons();

        // delete modules to avoid potential update and downgrade issues
        if (Folder::exists($path = JPATH_ROOT . '/plugins/system/yooessentials/modules')) {
            Folder::delete($path);

            // delete checksum.pass to force validation
            if (File::exists($path . '/checksum.pass')) {
                File::delete($path . '/checksum.pass');
            }
        }

        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        if (!in_array($type, ['install', 'update'])) {
            return true;
        }

        $this->adapter = $adapter;
        $this->database = Factory::getContainer()->get(DatabaseInterface::class);

        if ($type === 'install') {
            $this->enableExtension();
        }

        $this->patchUpdateSite();
        Helper::clearCache();

        return true;
    }

    public function install(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function update(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $adapter): bool
    {
        return true;
    }

    private function patchUpdateSite(): void
    {
        $site = $this->getUpdateSite($this->getExtensionId());
        $server = $this->adapter->manifest->updateservers->children()[0];

        if (!$site) {
            return;
        }

        // set name and location
        $site->name = strval($server['name']);
        $site->location = trim(strval($server));

        // set download id
        if (!$site->extra_query && ($key = $this->getInstallerDlid())) {
            $site->extra_query = "dlid={$key}";
        }

        $this->database->updateObject('#__update_sites', $site, 'update_site_id');
    }

    private function getExtensionId(): ?int
    {
        return Closure::bind(fn () => $this->currentExtensionId, $this->adapter, $this->adapter)();
    }

    private function relocateIcons(): void
    {
        $src = JPATH_ROOT . '/plugins/system/yooessentials/modules/icons/icons';
        $dst = JPATH_ROOT . '/media/yooessentials/icons';

        if (Folder::exists($src)) {
            Folder::copy($src, $dst, '', true);
            Folder::delete($src);
        }
    }

    private function isPremiumBeingInstalled(InstallerAdapter $adapter): bool
    {
        $src = $adapter->getParent()->getPath('source');

        return Folder::exists("$src/modules/access");
    }

    private function isPremiumInstalled(): bool
    {
        return Folder::exists(JPATH_ROOT . '/plugins/system/yooessentials/modules/access');
    }

    private function getInstallerDlid(): ?string
    {
        $query = $this->database
            ->getQuery(true)
            ->select('params')
            ->from('#__extensions')
            ->where("type = {$this->database->quote('plugin')}")
            ->where("folder = {$this->database->quote('installer')}")
            ->where("element = {$this->database->quote('zoolanders')}");

        if ($extension = $this->database->setQuery($query)->loadObject()) {
            $params = json_decode((string) $extension->params);
        }

        return $params->download_id ?? null;
    }

    private function getUpdateSite(?int $extensionId): ?object
    {
        $query = $this->database
            ->getQuery(true)
            ->select('s.*')
            ->from('#__update_sites AS s')
            ->innerJoin('#__update_sites_extensions AS se ON se.update_site_id = s.update_site_id')
            ->where("se.extension_id = {$extensionId}");

        return $extensionId ? $this->database->setQuery($query)->loadObject() : null;
    }

    private function enableExtension(): void
    {
        try {
            $query = $this->database
                ->getQuery(true)
                ->update('#__extensions')
                ->set($this->database->qn('enabled') . ' = ' . $this->database->q(1))
                ->where('type = ' . $this->database->quote('plugin'))
                ->where('folder = ' . $this->database->quote('system'))
                ->where('element = ' . $this->database->quote('yooessentials'));

            $this->database->setQuery($query)->execute();
        } catch (Throwable $e) {
            return;
        }
    }
};

return new YooessentialsInstallerScript();
