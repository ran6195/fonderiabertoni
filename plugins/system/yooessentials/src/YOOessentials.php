<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace Joomla\Plugin\System\YOOessentials;

use YOOtheme\Path;
use YOOtheme\Application;
use Joomla\Event\SubscriberInterface;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Event\Application\AfterInitialiseEvent;
use Joomla\CMS\Event\Extension\BeforeInstallEvent;
use Joomla\CMS\Event\Extension\BeforeUpdateEvent;

use function YOOtheme\app;

class YOOessentials extends CMSPlugin implements SubscriberInterface
{
    use Feature\ExtendsJoomlaApi;

    public static function getSubscribedEvents(): array
    {
        return [
            'onExtensionBeforeUpdate' => 'onExtensionBeforeUpdate',
            'onExtensionBeforeInstall' => 'onExtensionBeforeInstall',
            'onContentPrepare' => 'onContentPrepare',
            'onApiGetFields' => 'onApiGetFields',
            'onAfterInitialise' => 'onAfterInitialise',
        ];
    }

    public function onExtensionBeforeUpdate(BeforeUpdateEvent $event): void
    {
        $manifest = $event->getManifest();

        if ($manifest) {
            Helper::preinstallThemeCheck($manifest);
        }
    }

    public function onExtensionBeforeInstall(BeforeInstallEvent $event): void
    {
        $manifest = $event->getManifest();

        if ($manifest) {
            Helper::preinstallThemeCheck($manifest);
        }
    }

    public function onAfterInitialise(AfterInitialiseEvent $event): void
    {
        try {
            Helper::validatePlatform();
            Helper::validateChecksums();
        } catch (\RuntimeException $e) {
            Helper::adminNotice($e->getMessage());

            return;
        }

        if (!class_exists(Application::class, false)) {
            return;
        }

        include_once __DIR__ . '/../modules/autoload.php';

        // TODO: next major move to unique alias and drop yooessentials_url
        // Path::setAlias('~yooessentials', Path::resolveAlias('~/plugins/system/yooessentials'));
        Path::setAlias('~yooessentials', dirname(__DIR__));
        Path::setAlias('~yooessentials_url', '~/plugins/system/yooessentials');

        $config = Helper::fetchConfig();

        $modules = [
            'platform',
            'core{,-{encryption,migration,api,auth{,-drivers},condition{,-rules},config,sources,debug,storage{,-adapters}}}',
        ];

        $addons = [
            'access' => '',
            'layout' => '',
            'dynamic' => '',
            'element' => '',
            'icon' => 'icon{,-collections}',
            'form' => 'form{,-action,-source,-captcha}',
            'source' => 'source{,-providers,-sources}',
            'integrations'
        ];

        foreach ($addons as $addon => $module) {
            if ($config[$addon]['state'] ?? true) {
                $modules[] = $module ?: $addon;
            }
        }

        app()->load('~yooessentials/modules/{' . implode(',', $modules) . '}{,-joomla}/bootstrap.php');
    }
}
