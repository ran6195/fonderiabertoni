<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use function YOOtheme\app;
use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Encryption\Encrypter;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Exceptions\ValidationException;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;

class FormValidator
{
    protected ?array $errors = null;

    /**
     * Constructor.
     */
    public function __construct(protected FormSubmissionRequest $submission, protected FormService $formService)
    {
    }

    public function validate(): bool
    {
        if (!$this->submission->form()) {
            return true;
        }

        if ($this->errors !== null) {
            return empty($this->errors);
        }

        $this->errors = $this->validateElements($this->submission);

        return empty($this->errors);
    }

    public function errors(?string $control = null): array
    {
        if ($control) {
            return $this->errors[$control] ?? [];
        }

        return $this->errors ?? [];
    }

    /**
     * Generate deterministic honeypot field name based on form ID and timestamp
     * This creates a time-locked field name that's only valid for that specific form render
     *
     * @param string $formId The form ID
     * @param string $timestamp Unix timestamp (as string) when the form was rendered
     * @return string The honeypot field name
     */
    public static function getHoneypotFieldName(string $formId, string $timestamp): string
    {
        // Use form ID + timestamp to generate a unique field name for each form render
        // This provides double validation: time-based submission check AND field name verification
        return 'h' . substr(md5($formId . $timestamp), 0, 8) . 'p';
    }

    /**
     * Generate fresh honeypot data for a form
     *
     * @param string $formId The form ID
     * @return array Array with 'name', 'time', and 'timestamp' keys
     */
    public static function generateHoneypotData(string $formId): array
    {
        /** @var Encrypter $crypt */
        $crypt = app(Encrypter::class);

        $timestamp = (new \DateTime())->format('U');
        $name = self::getHoneypotFieldName($formId, $timestamp);
        $time = base64_encode($crypt->encrypt($timestamp));

        return [
            'name' => $name,
            'time' => $time,
            'timestamp' => $timestamp
        ];
    }

    public function validateHoneypot(FormSubmissionRequest $submission): array
    {
        $form = $submission->form();

        if (!$form->setting('honeypot_enable', false)) {
            return [];
        }

        $minSeconds = $form->setting('honeypot_min_seconds', 5);
        $errorMessage = $form->setting('honeypot_error_message', '');

        $validator = new Validator();
        $validator->setName('honeypot');

        $validator->setTemplate($errorMessage ?: sprintf('You are submitting too fast, please wait %s seconds and try again.', $minSeconds));

        try {
            $validator->callback(function ($value) use ($submission, $form, $minSeconds) {
                /** @var Encrypter $crypt */
                $crypt = \YOOtheme\app(Encrypter::class);

                // First, we need to find the honeypot field by checking all fields matching pattern
                // We'll decrypt the timestamp to regenerate the field name
                $data = $submission->data();
                $honeypotTimeEncrypted = null;
                $honeypotTimestamp = null;

                // Look for any field ending with '_time' that matches honeypot pattern
                foreach ($data as $key => $val) {
                    if (preg_match('/^h[a-f0-9]{8}p_time$/', $key)) {
                        $honeypotTimeEncrypted = $val;

                        break;
                    }
                }

                if (!$honeypotTimeEncrypted) {
                    return false;
                }

                try {
                    $honeypotTimestamp = $crypt->decrypt(base64_decode($honeypotTimeEncrypted));
                } catch (\Exception $e) {
                    return false;
                }

                // Now we can generate the expected honeypot field name
                $honeypotName = self::getHoneypotFieldName($form->id(), $honeypotTimestamp);

                // Check if honeypot field was filled
                $honeypotValue = $submission->data($honeypotName);
                if ($honeypotValue) {
                    return false;
                }

                // Validate timestamp
                $time = \DateTime::createFromFormat('U', $honeypotTimestamp);
                if (!$time) {
                    return false;
                }

                $now = new \DateTime();
                if ($time >= $now) {
                    return false;
                }

                $seconds = $now->getTimestamp() - $time->getTimestamp();
                if ($seconds < $minSeconds) {
                    return false;
                }

                return true;
            });

            // We'll pass a dummy value since we're checking the field inside the callback
            $validator->check('');
        } catch (ValidationException $exception) {
            return ['honeypot' => Arr::wrap($exception->getMessage())];
        }

        return [];
    }

    public function validateElements(FormSubmissionRequest $submission): array
    {
        $errors = [];

        // Validate honeypot if enabled
        $honeypotErrors = $this->validateHoneypot($submission);
        if ($honeypotErrors) {
            $errors = array_merge($errors, $honeypotErrors);
        }

        foreach ($submission->form()->controls() as $control) {
            $type = $this->formService->getControlType($control);

            if (!$type) {
                continue;
            }

            $validation = $type->validation ?? null;
            if (!is_callable($validation)) {
                continue;
            }

            $name = $control['name'];
            $props = $control['props'];
            $label = $props['label'] ?? $name;
            $value = $submission->data($name);
            $control['value'] = $value;

            $validator = new Validator();
            $validator->setName($label);

            try {
                $validation($control, $validator, $submission);
                $validator->check($value);
            } catch (FormConfigurationException $e) {
                // Re-throw configuration exceptions so they can be handled by FormSubmissionRequest
                throw $e;
            } catch (ValidationException $exception) {
                if ($message = $props['error_message'] ?? false) {
                    $message = str_replace('{fieldlabel}', $label ?: $name, $message);
                    $exception->updateTemplate($message);
                }

                $errors[$name] = Arr::wrap($exception->getMessage());
            }
        }

        return $errors;
    }

    public function cleanupHoneypotData(FormSubmissionRequest $submission): void
    {
        $form = $submission->form();

        // Check if honeypot is enabled
        if (!$form->setting('honeypot_enable', false)) {
            return;
        }

        // Remove honeypot data by pattern matching
        $data = $submission->data();
        $keysToRemove = [];

        foreach ($data as $key => $val) {
            // Remove any field matching honeypot pattern (h[hash]p or h[hash]p_time)
            if (preg_match('/^h[a-f0-9]{8}p(_time)?$/', (string) $key)) {
                $keysToRemove[] = $key;
            }
        }

        foreach ($keysToRemove as $key) {
            unset($data[$key]);
        }

        $submission->setData($data);
    }
}
