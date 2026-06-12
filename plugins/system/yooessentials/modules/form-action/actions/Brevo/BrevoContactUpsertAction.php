<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Brevo;

use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Integrations\Brevo\InteractsWithApi;
use ZOOlanders\YOOessentials\Integrations\Brevo\Api\BrevoApiInterface;
use ZOOlanders\YOOessentials\Util;

class BrevoContactUpsertAction extends StandardAction
{
    use InteractsWithApi;

    public const NAME = 'brevo-contact-upsert';
    private const ATTRIBUTE_TYPE_NUMBER = 'number';
    private const ATTRIBUTE_TYPE_BOOLEAN = 'boolean';
    private const ATTRIBUTE_TYPE_DEFAULT = 'category';
    private const ATTRIBUTE_TYPE_MULTIPLE_CHOICE = 'multiple-choice';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        try {
            $api = self::getApiInstance($config->auth);
            $payload = $this->buildContactPayload($config, $api);

            $api->post('contacts', $payload);
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e instanceof \Exception ? $e : new \Exception($e->getMessage(), 0, $e));
        }

        return $next(
            $response->withDataLog([
                self::NAME => $config,
            ])
        );
    }

    protected function buildContactPayload(object $config, BrevoApiInterface $api): array
    {
        $contactFields = Util\Prop::filterByPrefix((array) $config, 'contact_');
        $coreAttributeFields = Util\Prop::filterByPrefix((array) $config, 'contact_attribute_');

        $payload = $contactFields;
        $payload['updateEnabled'] = $config->update_if_exists ?? false;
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

    protected static function standardizeCoreAttributes(array $attributes): ?\stdClass
    {
        $normalizedAttributes = new \stdClass();

        foreach ($attributes as $name => $value) {
            $normalizedAttributes->{strtoupper((string) $name)} = $value;
        }

        return empty((array) $normalizedAttributes) ? null : $normalizedAttributes;
    }

    protected static function standardizeCustomAttributes(array $attributes, BrevoApiInterface $api): ?\stdClass
    {
        $normalizedAttributes = new \stdClass();
        $attributeTypes = self::getAttributeTypes($api);

        foreach ($attributes as $attribute) {
            $attributeId = $attribute['id'] ?? null;

            if ($attributeId === null) {
                continue;
            }

            $value = $attribute['props']['value'] ?? null;
            $status = $attribute['props']['status'] ?? null;

            if ($status === 'disabled' || $value === null || $value === '') {
                continue;
            }

            $attributeType = $attributeTypes[$attributeId] ?? self::ATTRIBUTE_TYPE_DEFAULT;
            $normalizedAttributes->{$attributeId} = self::normalizeCustomAttributeValue($value, $attributeType);
        }

        return empty((array) $normalizedAttributes) ? null : $normalizedAttributes;
    }

    protected static function normalizeCustomAttributeValue(mixed $value, string $attributeType): mixed
    {
        switch ($attributeType) {
            case self::ATTRIBUTE_TYPE_BOOLEAN:
                return (bool) $value;

            case self::ATTRIBUTE_TYPE_NUMBER:
                return (float) $value;

            case self::ATTRIBUTE_TYPE_MULTIPLE_CHOICE:
                return array_map('trim', explode(',', (string) $value));

            default:
                return $value;
        }
    }

    protected static function mergeAttributes(?\stdClass ...$sets): \stdClass
    {
        $merged = new \stdClass();

        foreach ($sets as $set) {
            if ($set !== null) {
                foreach (get_object_vars($set) as $key => $value) {
                    $merged->{$key} = $value;
                }
            }
        }

        return $merged; // Always returns object, even if empty
    }

    protected static function getAttributeTypes(BrevoApiInterface $api): array
    {
        $attributes = $api->list('contacts/attributes', [
            'limit' => 50,
        ])['attributes'] ?? [];

        $attributeTypes = [];

        foreach ($attributes as $attribute) {
            $attributeTypes[$attribute['name']] = $attribute['type'] ?? self::ATTRIBUTE_TYPE_DEFAULT;
        }

        return $attributeTypes;
    }

    protected function validateConfig(object $config): void
    {
        if (empty($config->auth)) {
            throw ActionConfigurationException::create($this, 'Missing Authentication.');
        }

        $hasExternalId = false;
        $hasSms = false;

        foreach ($config->attributes ?? [] as $attribute) {
            $value = $attribute['props']['value'] ?? null;
            $status = $attribute['props']['status'] ?? null;

            if (($attribute['id'] ?? null) === 'EXT_ID' && $status !== 'disabled' && !empty($value)) {
                $hasExternalId = true;
            }

            if (($attribute['id'] ?? null) === 'SMS' && $status !== 'disabled' && !empty($value)) {
                $hasSms = true;
            }
        }

        if (empty($config->contact_email) && !($hasExternalId && $hasSms)) {
            throw ActionConfigurationException::create($this, 'Either email address OR both "EXT_ID" and "SMS" must be provided.');
        }
    }
}
