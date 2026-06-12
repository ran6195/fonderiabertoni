<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Airtable;

use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Form\Action\SaveToAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;

class AirtableActionUpsert extends SaveToAction
{
    use InteractsWithRecords;

    public const NAME = 'airtable-record-upsert';

    protected const DISABLED_VALUE = '';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        $data = $this->resolveData($config->content ?? []);
        $typecast = $config->typecast ?? false;

        try {
            self::createOrUpdateRecord($this, $data, $typecast);
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e);
        }

        return $next(
            $response->withDataLog([
                self::NAME => [
                    'config' => $config,
                    'data' => $data,
                ],
            ])
        );
    }

    protected function validateConfig(object $config): void
    {
        if (empty($config->auth)) {
            throw ActionConfigurationException::create($this, 'Missing Airtable Authentication.');
        }

        if (empty($config->base)) {
            throw ActionConfigurationException::create($this, 'Missing Base.');
        }

        if (empty($config->table)) {
            throw ActionConfigurationException::create($this, 'Missing Table.');
        }
    }
}
