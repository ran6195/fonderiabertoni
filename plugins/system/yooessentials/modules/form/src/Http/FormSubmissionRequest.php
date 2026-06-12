<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Http;

use function YOOtheme\app;
use YOOtheme\Arr;
use YOOtheme\Event;
use YOOtheme\Http\Request;
use ZOOlanders\YOOessentials\Form\Form;
use ZOOlanders\YOOessentials\Form\FormService;
use ZOOlanders\YOOessentials\Form\FormValidator;
use ZOOlanders\YOOessentials\Session;

class FormSubmissionRequest
{
    protected array $data = [];

    protected array $meta = [];

    protected array $errors = [];

    protected array $config = [];

    public string $csrfFormToken = '';

    public string $csrfTokenName = '';

    public string $csrfTokenValue = '';

    protected ?Form $form = null;

    /** @var FormValidator */
    protected $validator;

    /** @var string */
    public const SUBMISSION_EVENT = 'form.submission';
    public const SUBMIT_URL = '/yooessentials/form';

    /**
     * Constructor.
     */
    public function __construct(protected Request $request, protected Session $session, protected FormService $formService)
    {
        $formId = $request->getParam('formid');

        // get data from request
        if ($formId) {
            $formId = $this->cleanFormId($formId);
            $this->form = $this->formService->loadForm($formId);

            $header = $request->getHeader('Referer');
            $this->loadDataFromRequest();
            $this->meta = [
                'referer' => array_shift($header),
                'timestamp' => (new \DateTime())->format('Y-m-d H:i:s'),
            ];

            // clean data
            unset($this->data['option'], $this->data['style'], $this->data['p']);

            return;
        }

        // or from session
        if ($submission = $session->get('yooessentials.submission')) {
            $this->meta = $submission['meta'];
            $this->data = $submission['data'];
            $this->form = $this->formService->loadForm($this->data['formid']);

            $session->clear('yooessentials.submission');
        }
    }

    public function setForm(Form $form): self
    {
        $this->form = $form;

        return $this;
    }

    public function setData(array $data): self
    {
        $this->data = $data;

        return $this;
    }

    public function setMeta(array $meta): self
    {
        $this->meta = $meta;

        return $this;
    }

    public function process(FormSubmissionResponse $response): FormSubmissionResponse
    {
        if ($this->form() === null) {
            $response->withStatus(403, 'Direct form submissions are forbidden');

            return $response;
        }

        if (empty($this->form->config())) {
            return $response->withConfigurationError(
                'Form configuration is missing.',
                'The form element configuration could not be loaded. Please check the form setup in the builder.'
            );
        }

        $actions = $this->form()->actions();

        if (empty($actions) && $this->isAjax() && !$this->form()->hasExternalActionUrl()) {
            return $response->withConfigurationError(
                'No After Submit actions set.',
                'This form requires at least one "After Submit" action. Please add an action in the form settings.'
            );
        }

        try {
            $this->formService->processElementSubmission($this, $response);

            return Event::emit(
                FormSubmissionRequest::SUBMISSION_EVENT . '|middleware',
                fn (FormSubmissionResponse $response) => $response,
                $response
            );
        } catch (\Throwable $e) {
            if (app()->config->get('app.debug')) {
                return $response->addExceptionDetails($e);
            }

            return $response->withUnexpectedError();
        }
    }

    public function request(): Request
    {
        return $this->request;
    }

    public function parseTags(string $content): string
    {
        return FormService::parseTags($content, $this->data());
    }

    public function isAjax(): bool
    {
        return 'XMLHttpRequest' === ($this->request()->getHeader('X-Requested-With')[0] ?? null);
    }

    public function form(): ?Form
    {
        return $this->form;
    }

    public function validator(): FormValidator
    {
        if (!$this->validator) {
            $this->validator = new FormValidator($this, $this->formService);
        }

        return $this->validator;
    }

    public function toArray(): array
    {
        return [
            'meta' => $this->meta,
            'data' => $this->data(),
            'errors' => $this->validator()->errors(),
        ];
    }

    public function data(?string $key = null)
    {
        if ($key) {
            // Convert array notation foo[bar][zar] to dot notation foo.bar.zar
            $key = str_replace(['[', ']'], ['.', ''], $key);

            return Arr::get($this->data, $key);
        }

        return $this->data;
    }

    protected function loadDataFromRequest(): void
    {
        // Fix php converting spaces and dots into underscores
        // @see https://www.php.net/manual/en/language.variables.external.php

        $this->data = $this->request->getParsedBody();

        $controlNames = array_filter(
            array_map(fn ($control) => $control['name'] ?? null, $this->form->controls())
        );

        foreach ($controlNames as $controlName) {
            $phpControlName = str_replace('.', '_', str_replace(' ', '_', $controlName));

            if ($phpControlName === $controlName) {
                continue;
            }

            if (!isset($this->data[$phpControlName])) {
                continue;
            }

            if (array_key_exists($phpControlName, $controlNames)) {
                continue;
            }

            $this->data[$controlName] = $this->data[$phpControlName];
            unset($this->data[$phpControlName]);
        }
    }

    private function cleanFormId(string $formId): string
    {
        $pattern = '/[^A-Z0-9_\.-]/i';

        $result = preg_replace($pattern, '', $formId);

        return ltrim((string) $result, '.');
    }
}
