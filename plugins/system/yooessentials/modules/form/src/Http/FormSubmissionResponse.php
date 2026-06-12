<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Http;

use ZOOlanders\YOOessentials\Form\Action\ActionConfigurationException;
use ZOOlanders\YOOessentials\Form\Action\ActionRuntimeException;
use function YOOtheme\app;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Repository;
use ZOOlanders\YOOessentials\Form\FormConfigurationException;

class FormSubmissionResponse
{
    protected Repository $data;

    protected Repository $errors;

    protected Repository $ignoredExceptions;

    protected Repository $configurationErrors;

    protected string $referrer = '';

    public function __construct(protected FormSubmissionRequest $submission, protected Response $response)
    {
        $this->data = new Repository();
        $this->errors = new Repository();
        $this->ignoredExceptions = new Repository();
        $this->configurationErrors = new Repository();
    }

    public function withStatus(int $code, string $reasonPhrase = ''): self
    {
        $this->response = $this->response->withStatus($code, $reasonPhrase);

        return $this;
    }

    public function withJson($data, ?int $status = null): self
    {
        $this->response = $this->response->withJson($data, $status);

        return $this;
    }

    public function withRedirect(string $url, int $status = 302): self
    {
        $this->response = $this->response->withRedirect($url, $status);

        return $this;
    }

    public function withData($data): self
    {
        $this->data->add('', $data);

        return $this;
    }

    public function withDataLog(array $data): self
    {
        if (app()->config->get('app.debug')) {
            $this->data->add('datalog', $data);
        }

        return $this;
    }

    public function withExceptionLog(string $action, \Throwable $e): self
    {
        $this->ignoredExceptions->add('', [[
            'action' => $action,
            'log' => $e->getMessage(),
            'trace' => $this->formatErrorTrace($e->getTrace()),
        ]]);

        return $this;
    }

    public function withError(string $message, ?string $title = null, ?string $field = null, ?string $details = null, ?array $trace = null): self
    {
        $error = [
            'message' => $message,
        ];

        if ($title !== null) {
            $error['title'] = $title;
        }

        if ($field !== null) {
            $error['field'] = $field;
        }

        if ($details !== null) {
            $error['details'] = $details;
        }

        if ($trace !== null) {
            $error['trace'] = $trace;
        }

        $this->errors->add('', [$error]);

        return $this;
    }

    public function withUnexpectedError(): self
    {
        return $this->withError(
            'Please try again or contact us about this issue.',
            'Unexpected Submission Error',
        );
    }

    public function withValidationError(string $message, ?string $field = null): self
    {
        return $this->withError($message, field: $field);
    }

    public function withConfigurationError(string $title, string $message): self
    {
        $error = [
            'title' => $title,
            'message' => $message,
        ];

        $this->configurationErrors->add('', [$error]);

        return $this;
    }

    public function getData(): Repository
    {
        return $this->data;
    }

    public function setData($data): self
    {
        $this->data->set('', $data);

        return $this;
    }

    public function clearData(): self
    {
        $this->data = new Repository();

        return $this;
    }

    public function clearErrors(): self
    {
        $this->ignoredExceptions = new Repository();
        $this->errors = new Repository();
        $this->configurationErrors = new Repository();

        return $this;
    }

    public function submission(): FormSubmissionRequest
    {
        return $this->submission;
    }

    public function hasErrors(): bool
    {
        try {
            $valid = $this->submission()->validator()->validate();
        } catch (FormConfigurationException $e) {
            $this->withConfigurationError($e->title(), $e->getMessage());

            return true;
        }

        return !$valid || count($this->errors->values()) > 0 || count($this->configurationErrors->values()) > 0;
    }

    public function respond(): Response
    {
        if ($this->hasErrors()) {
            return $this->errorResponse();
        }

        return $this->successResponse();
    }

    protected function successResponse(): Response
    {
        if ($this->submission()->isAjax()) {
            $this->withStatus(200);
            $this->withData([
                'success' => true,
                'ignored_errors' => $this->ignoredExceptions->values(),
            ]);

            return $this->response->withJson($this->data->values());
        }

        return $this->response;
    }

    protected function errorResponse(): Response
    {
        if ($this->submission()->isAjax()) {
            $errors = $this->errors->values();

            // Convert validator errors to error objects
            $validationErrors = $this->submission()
                ->validator()
                ->errors();

            foreach ($validationErrors as $field => $messages) {
                foreach ($messages as $message) {
                    $errors[] = [
                        'message' => $message,
                        'field' => $field,
                    ];
                }
            }

            $responseData = [
                'success' => false,
                'errors' => $errors,
                'ignored_errors' => $this->ignoredExceptions->values(),
                'formid' => $this->submission()->form()->id()
            ];

            if (app()->config->get('app.debug')) {
                $responseData['datalog'] = $this->data->get('datalog') ?? [];
                $responseData['configuration_errors'] = $this->configurationErrors->values();
            }

            return $this->response->withStatus(422, 'Invalid submitted data.')->withJson($responseData);
        }

        $headers = $this->submission()
            ->request()
            ->getHeader('Referer');
        $referrer = array_pop($headers);

        if ($this->submission()->form() !== null) {
            $referrer .=
                '#form-' .
                $this->submission()
                ->form()
                ->id();
        }

        return $this->response->withRedirect($referrer);
    }

    public function addExceptionDetails(\Throwable $e, bool $error = true): self
    {
        $action = null;
        if ($e instanceof ActionRuntimeException || $e instanceof ActionConfigurationException) {
            $action = $e->action();
            if ($action !== null) {
                $this->withDataLog($action->getConfig());
            }
        }

        $formid = $this->submission()->form()->id() ?? 'unknown';
        $actionConfig = $action?->getConfig();
        $actionId = $actionConfig['action_id'] ?? 'unknown';
        $actionName = ($action !== null)
            ? (new \ReflectionClass($action))->getShortName()
            : 'Unknown Action';

        if ($e instanceof ActionConfigurationException) {
            $title = "$actionName ($actionId) configuration error on form ($formid)";
            $message = $e->getMessage();

            return $error ? $this->withConfigurationError($title, $message) : $this->withExceptionLog($actionName, $e);
        }

        $trace = $this->formatErrorTrace($e->getTrace());

        return $error ? $this->withError($e->getMessage(), 'Unexpected Submission Error', trace: $trace) : $this->withExceptionLog($actionName, $e);
    }

    public function formatErrorTrace(array $trace): array
    {
        if (empty($trace)) {
            return [];
        }

        // Find the first non-framework frame (root cause)
        $rootCause = null;
        foreach ($trace as $frame) {
            if (!$this->isFrameworkCode($frame)) {
                $rootCause = $this->formatFrame($frame);

                break;
            }
        }

        // Format full trace (limit to first 10 frames for readability)
        $fullTrace = [];
        $limitedTrace = array_slice($trace, 0, 10);

        foreach ($limitedTrace as $frame) {
            $fullTrace[] = $this->formatFrame($frame);
        }

        return [
            'rootCause' => $rootCause,
            'frames' => $fullTrace,
            'frameCount' => count($trace)
        ];
    }

    private function formatFrame(array $frame): array
    {
        return [
            'file' => $frame['file'] ?? 'unknown',
            'line' => $frame['line'] ?? 0,
            'function' => ($frame['class'] ?? '') . ($frame['type'] ?? '') . ($frame['function'] ?? 'unknown'),
            'display' => sprintf(
                '%s:%d in %s()',
                basename($frame['file'] ?? 'unknown'),
                $frame['line'] ?? 0,
                ($frame['class'] ?? '') . ($frame['type'] ?? '') . ($frame['function'] ?? 'unknown')
            )
        ];
    }

    private function isFrameworkCode(array $frame): bool
    {
        $file = $frame['file'] ?? '';
        $frameworkPaths = ['/vendor/', '/src/Http/', '/src/Action/', '/src/Form/'];

        foreach ($frameworkPaths as $path) {
            if (strpos($file, $path) !== false) {
                return true;
            }
        }

        return false;
    }
}
