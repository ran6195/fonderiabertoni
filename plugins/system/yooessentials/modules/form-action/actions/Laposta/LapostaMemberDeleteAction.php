<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Laposta;

use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Integrations\Laposta\InteractsWithApi;
use ZOOlanders\YOOessentials\Util;

class LapostaMemberDeleteAction extends StandardAction
{
    use InteractsWithApi;

    public const NAME = 'laposta-member-delete';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        $member = Util\Prop::filterByPrefix((array) $config, 'member_');

        try {
            $api = self::getApiInstance($config->auth);

            $api->deleteMember($member['list_id'], urlencode((string) $member['email']));
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e instanceof \Exception ? $e : new \Exception($e->getMessage(), 0, $e));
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

        if (empty($config->member_list_id)) {
            throw ActionConfigurationException::create($this, 'Missing List.');
        }

        if (empty($config->member_email)) {
            throw ActionConfigurationException::create($this, 'Missing Email Address.');
        }

        return $config;
    }
}
