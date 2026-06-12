<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Controller;

use function YOOtheme\app;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Form\FormService;
use ZOOlanders\YOOessentials\Form\FormValidator;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Session;

class FormController
{
    public const GET_TOKENS_URL = '/yooessentials/form/tokens';

    public function __construct(protected FormService $formService)
    {
    }

    public function submit(FormSubmissionRequest $submission, Response $response, Session $session)
    {
        $response = new FormSubmissionResponse($submission, $response);

        if ($response->hasErrors()) {
            $session->set('yooessentials.submission', $submission->toArray());

            return $response->respond();
        }

        $response = $submission->process($response);

        // Save the form even when an action has failed
        if ($response->hasErrors()) {
            $session->set('yooessentials.submission', $submission->toArray());
        }

        return $response->respond();
    }

    public function getTokens(FormSubmissionRequest $submission, Response $response)
    {
        // This endpoint provides fresh CSRF and honeypot tokens for cached pages
        // When page cache is enabled, the form may contain stale tokens from a previous session
        // The JavaScript component calls this endpoint on page load to get fresh tokens

        /** @var FormService $formService */
        $formService = app(FormService::class);

        $formId = $submission->request()->getParam('formid');

        if (!$formId) {
            return $response->withStatus(400, 'Missing form ID')->withJson([
                'success' => false,
                'error' => 'Form ID is required'
            ]);
        }

        $form = $formService->loadForm($formId);

        $result = [
            'csrf' => $submission->csrfTokenName
        ];

        // Generate honeypot data if enabled
        if ($form->setting('honeypot_enable', false)) {
            $honeypotData = FormValidator::generateHoneypotData($formId);
            $result['hp'] = $honeypotData['name'];
            $result['time'] = $honeypotData['time'];
        }

        return $response->withJson($result);
    }
}
