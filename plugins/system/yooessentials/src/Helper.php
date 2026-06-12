<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace Joomla\Plugin\System\YOOessentials;

use SplFileInfo;
use SimpleXMLElement;
use RuntimeException;
use FilesystemIterator;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

abstract class Helper
{
    const MIN_PHP_VERSION = '8.1';
    const MIN_JOOMLA_VERSION = '5.4';
    const MIN_YOO_VERSION = '5.0';
    const MAX_YOO_VERSION = '5.0.99';
    const BLOCK_YOO_UPDATE = 'YES';

    public static function adminNotice(string $message): void
    {
        $app = Factory::getApplication();

        if ($app->isClient('administrator')) {
            $app->enqueueMessage($message, 'warning');
        }
    }

    public static function validatePlatform(): void
    {
        if (version_compare(PHP_VERSION, self::MIN_PHP_VERSION, 'lt')) {
            throw new RuntimeException(
                sprintf(
                    'Essentials for YOOtheme Pro requires PHP v%s or later. Current version: %s',
                    self::MIN_PHP_VERSION,
                    PHP_VERSION
                )
            );
        }

        if (version_compare(JVERSION, self::MIN_JOOMLA_VERSION, 'lt')) {
            throw new RuntimeException(
                sprintf(
                    'Essentials for YOOtheme Pro requires Joomla v%s or later. Current version: %s',
                    self::MIN_JOOMLA_VERSION,
                    JVERSION
                )
            );
        }

        $theme = @simplexml_load_file(JPATH_ROOT . '/templates/yootheme/templateDetails.xml');

        if ($theme === null) {
            throw new RuntimeException(
                sprintf(
                    'Essentials for YOOtheme Pro requires YOOtheme theme to be present and active.',
                )
            );
        }

        $themeVersion = (string) ($theme->version ?? '');

        if (version_compare($themeVersion, self::MIN_YOO_VERSION, 'lt')) {
            throw new RuntimeException(
                sprintf(
                    'Essentials for YOOtheme Pro requires YOOtheme Pro v%s or later. Current version: %s',
                    self::MIN_YOO_VERSION,
                    $themeVersion
                )
            );
        }

        if (version_compare($themeVersion, self::MAX_YOO_VERSION, 'gt')) {
            throw new RuntimeException(
                sprintf(
                    'Essentials for YOOtheme Pro does not support YOOtheme Pro v%s. Please update Essentials or downgrade YOOtheme Pro to v%s or earlier.',
                    $themeVersion,
                    self::MAX_YOO_VERSION
                )
            );
        }
    }

    // checks if the theme being installed is compatible with the plugin
    public static function preinstallThemeCheck(SimpleXMLElement $manifest): void
    {
        if ((string) $manifest->packagename !== 'yootheme') {
            return;
        }

        $version = (string) $manifest->version;

        if (
            version_compare($version, self::MIN_YOO_VERSION, 'lt') ||
            (self::BLOCK_YOO_UPDATE === 'YES' && version_compare($version, self::MAX_YOO_VERSION, 'gt'))
        ) {
            throw new RuntimeException(
                sprintf(
                    'Essentials for YOOtheme Pro does not support YOOtheme Pro v%s. Update or disable Essentials before retrying.',
                    $version
                )
            );
        }
    }

    public static function validateChecksums(bool $force = false): void
    {
        $root = JPATH_ROOT . '/plugins/system/yooessentials';
        $checksums = "$root/checksums";
        $checksumsPass = "$root/checksums.pass";

        if (!$force && file_exists($checksumsPass)) {
            return;
        }

        $file = file_exists($checksums) ? fopen($checksums, 'r') : null;

        // skip if checksum file is missing
        if (!$file) {
            return;
        }

        $log = [];
        while ($row = fgets($file)) {
            list($md5, $fileName) = explode(' ', trim($row), 2);

            $filePath = $root . '/' . trim($fileName);

            if (!file_exists($filePath)) {
                $log['missing'][] = $filePath;

                continue;
            }

            $fileMd5 = md5_file($filePath);

            if ($fileMd5 !== $md5) {
                $log['changed'][] = $filePath;
            }
        }

        if (empty($log)) {
            ($file = fopen($checksumsPass, 'w')) or die('Unable to create file!');
            fwrite($file, 'OK');
            fclose($file);
        }

        if (!empty($log)) {
            $message = 'Essentials for YOOtheme Pro execution has been prevented due to corrupted installation or altered files. Please reinstall the plugin.';
            $message .= '<br>';

            foreach ($log as $type => $files) {
                $type = strtoupper($type);
                foreach ($files as $file) {
                    $message .= "<br>$type - $file";
                }
            }

            throw new RuntimeException($message);
        }
    }

    public static function fetchConfig(): array
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);
        $query
            ->select('custom_data')
            ->from('#__extensions')
            ->where('element = ' . $db->q('yooessentials'))
            ->where('folder = ' . $db->q('system'));
        $db->setQuery($query);

        $config = $db->loadObject();

        return json_decode((string) $config->custom_data, true) ?: [];
    }

    public static function clearCache($files = null): void
    {
        $files = $files ?: self::getCacheFiles();

        foreach ($files as $file) {
            if (is_iterable($file)) {
                self::clearCache($file);
            } elseif ($file->isFile()) {
                unlink($file->getRealPath());
            } elseif ($file->isDir()) {
                rmdir($file->getRealPath());
            }
        }
    }

    private static function getCacheFiles(): array
    {
        $files = [new SplFileInfo(JPATH_ROOT . '/templates/yootheme/cache/schema-1.gql')];

        $cachePath = JPATH_ROOT . '/templates/yootheme/cache/yooessentials';

        if (file_exists($cachePath)) {
            $iterator = new RecursiveDirectoryIterator($cachePath, FilesystemIterator::SKIP_DOTS);
            $files[] = new RecursiveIteratorIterator($iterator, RecursiveIteratorIterator::CHILD_FIRST);
        }

        return $files;
    }
}
