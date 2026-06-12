<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\MailerLite;

use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Integrations\MailerLite\InteractsWithApi;
use ZOOlanders\YOOessentials\Integrations\MailerLite\Api\MailerLiteApiInterface;
use ZOOlanders\YOOessentials\Util;

class MailerLiteSubscriberDeleteAction extends StandardAction
{
    use InteractsWithApi;

    public const NAME = 'mailerlite-subscriber-delete';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validate($config);

        try {
            /** @var MailerLiteApiInterface $api */
            $api = self::getApiInstance($config->auth);

            $subscriber = Util\Prop::filterByPrefix((array) $config, 'subscriber_');

            if (!empty($config->forget)) {
                $api->forgetSubscriber($subscriber['email']);
            } else {
                $api->deleteSubscriber($subscriber['email']);
            }
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e instanceof \Exception ? $e : new \Exception($e->getMessage(), 0, $e));
        }

        return $next(
            $response->withDataLog([
                self::NAME => $config,
            ])
        );
    }

    protected function validate(object &$config): object
    {
        if (empty($config->auth)) {
            throw ActionConfigurationException::create($this, 'Missing Authentication.');
        }

        if (empty($config->subscriber_email)) {
            throw ActionConfigurationException::create($this, 'Missing Email Address.');
        }

        return $config;
    }
}
