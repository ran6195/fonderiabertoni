<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\GoogleSheets;

use RuntimeException;
use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use ZOOlanders\YOOessentials\Form\Action\SaveToAction;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Integrations\GoogleSheets\InteractsWithSheet;

class GoogleSheetsUpsertAction extends SaveToAction
{
    use InteractsWithSheet;

    public const NAME = 'google-sheets-record-upsert';

    protected const DISABLED_VALUE = '';

    public function __invoke(FormSubmissionResponse $response, callable $next): FormSubmissionResponse
    {
        $config = (object) $this->getConfig();

        $this->validateConfig($config);

        $data = $this->resolveData($config->content ?? []);

        try {
            self::saveSheet($data, $config);
        } catch (RuntimeException $e) {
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
        if (empty($config->account)) {
            throw ActionConfigurationException::create($this, 'Missing Google Account Authentication.');
        }

        if (empty($config->sheet_id)) {
            throw ActionConfigurationException::create($this, 'Missing Spreadsheet ID.');
        }
    }
}
