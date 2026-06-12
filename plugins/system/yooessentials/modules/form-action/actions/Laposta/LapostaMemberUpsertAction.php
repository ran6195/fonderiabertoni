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

class LapostaMemberUpsertAction extends StandardAction
{
    use InteractsWithApi;

    public const NAME = 'laposta-member-upsert';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        try {
            $api = self::getApiInstance($config->auth);

            $member = Util\Prop::filterByPrefix((array) $config, 'member_');
            $options = Util\Prop::filterByPrefix((array) $config, 'option_');

            $customFields = $this->prepareCustomFields($config->custom_fields ?? []);

            $options = array_filter([
                'upsert' => !empty($options['upsert']) ? 'true' : null,
                'suppress_reactivation' => !empty($options['suppress_reactivation']) ? 'true' : null,
                'suppress_email_notification' => !empty($options['suppress_email_notification']) ? 'true' : null,
                'ignore_doubleoptin' => !empty($options['ignore_doubleoptin']) ? 'true' : null,
            ]);

            $data = array_filter([
                'list_id' => $member['list_id'],
                'email' => $member['email'],
                'ip' => !empty($member['ip']) ? $member['ip'] : ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'),
                'source_url' => $member['source_url'] ?? null,
                'custom_fields' => !empty($customFields) ? $customFields : null,
                'options' => !empty($options) ? $options : null,
            ], fn ($v) => $v !== null);

            $api->upsertMember($data);
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e instanceof \Exception ? $e : new \Exception($e->getMessage(), 0, $e));
        }

        return $next(
            $response->withDataLog([
                self::NAME => $config,
            ])
        );
    }

    protected function prepareCustomFields(array $fields): array
    {
        $result = [];

        foreach ($fields as $field) {
            $value = $field['props']['value'] ?? null;
            $status = $field['props']['status'] ?? null;

            if ($status === 'disabled' || $value === null || $value === '') {
                continue;
            }

            $datatype = $field['meta']['type'] ?? 'text';

            switch ($datatype) {
                case 'numeric':
                    $value = (float) $value;

                    break;

                case 'select_multiple':
                    $value = is_array($value) ? $value : array_map('trim', explode(',', (string) $value));

                    break;
            }

            $result[$field['id']] = $value;
        }

        return $result;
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
