<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Mailchimp;

use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;

class MailchimpActionRemoveMember extends StandardAction
{
    use HasApiRequest;
    use HasValidation;

    public const NAME = 'mailchimp-member-remove';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        try {
            $api = self::api($config->auth);
            $memberId = md5((string) $config->member_email_address);

            if ($config->delete ?? false) {
                $api->deleteListMember($config->list, $memberId);
            } else {
                $api->archiveListMember($config->list, $memberId);
            }
        } catch (\Throwable $e) {
            $error = self::mapError($e->getMessage(), $config) ?: $e->getMessage();

            throw ActionRuntimeException::create($this, $error, $e);
        }

        return $next($response);
    }
}
