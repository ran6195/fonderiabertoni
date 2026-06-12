<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\app;
use YOOtheme\Url;
use ZOOlanders\YOOessentials\Form\FormService;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Encryption\Encrypter;
use ZOOlanders\YOOessentials\Form\FormValidator;
use ZOOlanders\YOOessentials\Form\Controller\FormController;

/** @var FormService $formService */
$formService = app(FormService::class);

/** @var FormSubmissionRequest $submission */
$submission = app(FormSubmissionRequest::class);

/** @var Encrypter $crypt */
$crypt = app(Encrypter::class);

$form = $formService->loadForm($node->formid, $node);

$formEl = $this->el('form');

$settings = [
    'html5validation' => $form->setting('html5validation', true),
    'reset_after_submit' => $form->setting('reset_after_submit', true),
    'errors_display' => (object) array_filter([
        'modal' => $form->setting('errors_display_modal', false),
        'modal_content' => $form->setting('errors_display_modal_content', false),
        'modal_center' => $form->setting('errors_display_modal_center', false),
    ]),
];

$formEl->attr([
    'novalidate' => true,
    'action' => $form->actionUrl(),
    'method' => $form->actionMethod(),
    'data-uk-ye-form' => json_encode(['settings' => $settings]),
    'data-form-id' => $form->id(),
    'data-validate-action' => $form->validationActionUrl(),
    'data-tokens-url' => Url::route(FormController::GET_TOKENS_URL),
]);

$errors = $this->el(
    'div',
    [
        'data-ye-form-errors' => true,
    ],
    ''
);

$this->render("{$__dir}/template-hooks", ['form' => $form]);

$honeypotTimestamp = (new DateTime())->format('U');
$honeypotName = FormValidator::getHoneypotFieldName($form->id(), $honeypotTimestamp);
$honeypotTime = base64_encode($crypt->encrypt($honeypotTimestamp));

?>

<?= $formEl($props, array_filter($attrs)) ?>

<?= $builder->render($children) ?>

<input type="hidden" name="formid" value="<?= $form->id() ?>" />
<input type="hidden" name="" value="<?= $submission->csrfTokenValue ?>" data-ye-form-csrf-token />
<?php if ($form->setting('honeypot_enable', false)): ?>
    <input type="text" name="<?= $honeypotName ?>" value="" class="uk-hidden" autocomplete="off"
        tabindex="-1"
        aria-hidden="true" />
    <input type="hidden" name="<?= $honeypotName ?>_time" value="<?= $honeypotTime ?>" />
<?php endif; ?>
<?= $errors() ?>
<?= $formEl->end() ?>