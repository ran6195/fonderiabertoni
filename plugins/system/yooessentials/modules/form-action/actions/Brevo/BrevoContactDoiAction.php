<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Brevo;

use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Integrations\Brevo\Api\BrevoApiInterface;
use ZOOlanders\YOOessentials\Util;

class BrevoContactDoiAction extends BrevoContactUpsertAction
{
    public const NAME = 'brevo-contact-doi';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        try {
            $api = self::getApiInstance($config->auth);
            $payload = $this->buildDoubleOptInPayload($config, $api);

            $api->post('contacts/doubleOptinConfirmation', $payload);
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e instanceof \Exception ? $e : new \Exception($e->getMessage(), 0, $e));
        }

        return $next(
            $response->withDataLog([
                self::NAME => $config,
            ])
        );
    }

    protected function buildDoubleOptInPayload(object $config, BrevoApiInterface $api): array
    {
        $contactFields = Util\Prop::filterByPrefix((array) $config, 'contact_');
        $coreAttributeFields = Util\Prop::filterByPrefix((array) $config, 'contact_attribute_');
        $doubleOptInFields = Util\Prop::filterByPrefix((array) $config, 'doi_');

        $payload = array_merge($contactFields, $doubleOptInFields);
        $payload['attributes'] = self::mergeAttributes(
            self::standardizeCoreAttributes($coreAttributeFields),
            self::standardizeCustomAttributes($config->attributes ?? [], $api)
        );

        // Remove empty array values to prevent API errors
        $payload = array_filter($payload, static function ($value) {
            return !is_array($value) || !empty($value);
        });

        return $payload;
    }

    protected function validateConfig(object $config): void
    {
        parent::validateConfig($config);

        if (empty($config->contact_includeListIds)) {
            throw ActionConfigurationException::create($this, 'Include List IDs must be provided.');
        }

        if (empty($config->doi_templateId)) {
            throw ActionConfigurationException::create($this, 'Template ID must be provided.');
        }

        if (empty($config->doi_redirectionUrl)) {
            throw ActionConfigurationException::create($this, 'Redirection URL must be provided.');
        }
    }
}
