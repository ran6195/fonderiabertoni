<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Airtable;

use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Form\Action\StandardAction;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;

class AirtableActionDelete extends StandardAction
{
    use InteractsWithRecords;

    public const NAME = 'airtable-record-delete';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        try {
            self::deleteRecord($this);
        } catch (\Throwable $e) {
            throw ActionRuntimeException::create($this, $e->getMessage(), $e);
        }

        return $next(
            $response->withDataLog([
                self::NAME => [
                    'config' => $config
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

        if (empty($config->record)) {
            throw ActionConfigurationException::create($this, 'Missing Record ID.');
        }
    }
}
