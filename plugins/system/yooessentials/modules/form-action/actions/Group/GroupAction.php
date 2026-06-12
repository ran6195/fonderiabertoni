<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Group;

use function YOOtheme\app;
use YOOtheme\Middleware;
use ZOOlanders\YOOessentials\Form\Action\ActionManager;
use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;

class GroupAction extends StandardAction
{
    public const NAME = 'group';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = $this->getConfig();

        /** @var ActionManager $actionManager */
        $actionManager = app(ActionManager::class);

        // Convert raw action configs to ActionInstance objects
        $actions = array_map(
            fn ($actionConfig) => $actionManager->actionFromConfig((array) $actionConfig),
            $config['actions'] ?? []
        );

        // Filter out null values (invalid actions)
        $actions = array_filter($actions, fn ($action) => $action !== null);
        // Re-index array to ensure sequential keys (required by Middleware)
        $actions = array_values($actions);

        $middleware = new Middleware(fn () => $next($response), $actions);

        return $middleware($response);
    }
}
