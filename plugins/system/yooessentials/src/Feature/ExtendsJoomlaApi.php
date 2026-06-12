<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace Joomla\Plugin\System\YOOessentials\Feature;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\MVC\View\Event\OnGetApiFields;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\Component\Content\Site\Helper\RouteHelper;

/**
 * Handles Joomla REST API integration for the YOOessentials plugin.
 *
 * Responsibilities:
 *  - Appends a routed `url` property to article items during API serialization.
 *  - Whitelists that property in the API field allowlist.
 */
trait ExtendsJoomlaApi
{
    public function onContentPrepare(ContentPrepareEvent $event): void
    {
        if (!Factory::getApplication()->isClient('api')) {
            return;
        }

        if ($event->getContext() === 'com_content.article') {
            $article = $event->getItem();

            $link = RouteHelper::getArticleRoute(
                $article->id . ':' . ($article->alias ?? ''),
                $article->catid ?? 0,
                $article->language ?? null
            );

            $article->yooessentials = [
                'url' => Route::link('site', $link, false, Route::TLS_IGNORE, true),
            ];
        }
    }

    /**
     * Whitelists the `url` field for Joomla API article responses.
     */
    public function onApiGetFields(OnGetApiFields $event): void
    {
        if ($event->getArgument('context') !== 'articles') {
            return;
        }

        $event->addFields(['yooessentials']);
    }
}
