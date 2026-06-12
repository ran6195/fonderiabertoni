<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Redirect;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\UrlInterface;

class RedirectAction extends StandardAction
{
    public const NAME = 'redirect';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        return $next(
            $response->withData([
                'redirect' => [
                    'to' => app(UrlInterface::class)->cmsRoute($config->redirect ?? '', false),
                    'timeout' => (int) ($config->timeout ?? 0),
                    'blank' => $config->blank ?? false,
                ],
            ])
        );
    }

    protected function validateConfig(object $config): void
    {
        if (empty($config->redirect)) {
            throw ActionConfigurationException::create($this, 'Missing Redirect URL.');
        }
    }
}
