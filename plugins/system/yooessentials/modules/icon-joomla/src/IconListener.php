<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Icon\Joomla;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Document\HtmlDocument;
use Joomla\Input\Input;
use ZOOlanders\YOOessentials\Icon\IconLoader;

class IconListener
{
    public static function loadIcons404(
        IconLoader $loader,
        $event
    ) {
        $result = $event->getArguments()[0] ?? null;

        if (!$result) {
            return;
        }

        $icons = $loader->queued();
        // Check which icons where not rendered yet to avoid duplication
        $icons = $loader->yetToRender($icons);

        if (count($icons) <= 0) {
            return;
        }

        $iconScript = sprintf('UIkit.icon.add(%s)', json_encode($icons));

        // Append here because head is already rendered
        if (isset($result['customizer'])) {
            $result['customizer'] .= "<script>{$iconScript}</script>";
            $loader->addRenderedIcons($icons);
        }
    }

    public static function loadIcons(
        CMSApplication  $application,
        Input           $input,
        IconLoader      $loader,
        IconCacheHelper $cacheHelper,
        $context = null,
        $article = null,
        $params = []
    ) {
        $icons = $loader->queued();
        $isArticle = $input->getCmd('option') === 'com_content' && !$input->getCmd('task') && $input->getCmd('id');

        if ($isArticle) {
            [$articleId] = explode(':', $input->getString('id'));
            $icons = array_merge($icons, $cacheHelper->get((int) $articleId));
        }

        // Check which icons where not rendered yet to avoid duplication
        $icons = $loader->yetToRender($icons);
        if (count($icons) <= 0) {
            return;
        }

        $document = $application->getDocument();
        if (!$document instanceof HtmlDocument) {
            return;
        }

        // Error pages are dealt with by loadIcons404().
        if (method_exists($document, 'getType') && $document->getType() === 'error') {
            return;
        }

        $iconScript = sprintf('UIkit.icon.add(%s)', json_encode($icons));
        $document->addCustomTag("<script data-preview=\"diff\">{$iconScript}</script>");

        $loader->addRenderedIcons($icons);
    }
}
