<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Brevo;

use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Integrations\Brevo\InteractsWithApi;
use ZOOlanders\YOOessentials\Util;

class BrevoContactDeleteAction extends StandardAction
{
    use InteractsWithApi;

    public const NAME = 'brevo-contact-delete';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        $contact = (object) Util\Prop::filterByPrefix((array) $config, 'contact_');

        try {
            /** @var BrevoApiInterface $api */
            $api = self::getApiInstance($config->auth);

            $id = urlencode((string) $contact->email);
            $api->delete("contacts/$id");
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e);
        }

        return $next(
            $response->withDataLog([
                self::NAME => $config,
            ])
        );
    }

    protected function validateConfig(object &$config): object
    {
        if (empty($config->auth)) {
            throw ActionConfigurationException::create($this, 'Missing Authentication.');
        }

        if (empty($config->contact_email)) {
            throw ActionConfigurationException::create($this, 'Email address must be provided.');
        }

        return $config;
    }
}
