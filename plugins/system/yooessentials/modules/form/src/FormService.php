<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use YOOtheme\Config;
use YOOtheme\Builder;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Vendor\Symfony\Contracts\Cache\ItemInterface;
use ZOOlanders\YOOessentials\Vendor\Symfony\Contracts\Cache\CacheInterface;
use ZOOlanders\YOOessentials\Util;

class FormService
{
    protected bool $enabled = true;

    protected array $forms = [];

    public array $actions = [];

    /** @var callable */
    protected $loader;

    public function __construct(protected Config $config, protected Builder $builder, protected CacheInterface $cache)
    {
        $this->loader = $config->loadFile(...);
    }

    public function loadForm(string $formId, ?object $node = null): Form
    {
        if (isset($this->forms[$formId])) {
            return $this->forms[$formId];
        }

        $config = $this->loadConfig($formId, $node);

        $form = new Form($formId, $config);
        $this->setForm($form);

        return $form;
    }

    public function setForm(Form $form): static
    {
        $this->forms[$form->id()] = $form;

        return $this;
    }

    protected static function cacheKey(string $formId): string
    {
        return 'form.config.' . $formId;
    }

    /**
     * Load the form config from cache, or build from node
     */
    public function loadConfig(string $formId, ?object $node = null): array
    {
        $key = self::cacheKey($formId);

        // Rebuild config from the live builder node whenever it is available.
        // Submissions load from cache only, while renders refresh the cache entry in place.
        if (isset($node)) {
            $this->cache->delete($key);
        }

        return $this->cache->get($key, function (ItemInterface $item) use ($node) {
            if (!isset($node)) {
                // don't cache empty config
                $item->expiresAfter(0);

                return [];
            }

            // when node provided, build config and cache it
            $config['settings'] = Util\Prop::filterByPrefix($node->props ?? [], 'form_settings_');
            $config['hooks'] = Util\Prop::filterByPrefix($node->props ?? [], 'form_hooks_');
            $config['actions'] = $node->props['form_actions'] ?? [];
            $config['controls'] = $this->getControlList($node);

            return $config;
        });
    }

    public function getControlType(array $control): ?Builder\ElementType
    {
        return $this->builder->getType($control['type']);
    }

    public function getControlList($node): array
    {
        return array_reduce(
            $node->children,
            function ($carry, $node) {
                $type = $this->builder->getType($node->type);

                if (!$type) {
                    return $carry;
                }

                $isSubmittable = $type->submittable ?? false;
                $hasControls = $node->controls ?? false;

                if ($isSubmittable && $hasControls) {
                    foreach ($node->controls as $control) {
                        $carry[] = array_merge(['type' => $node->type], $control);
                    }
                }

                if ($node->children ?? false) {
                    $carry = array_merge($carry, $this->getControlList($node));
                }

                return $carry;
            },
            []
        );
    }

    public function processElementSubmission(
        FormSubmissionRequest $submission,
        FormSubmissionResponse $submissionResponse
    ): void {
        // Clean up honeypot data if enabled - delegate to validator
        $validator = new FormValidator($submission, $this);
        $validator->cleanupHoneypotData($submission);

        foreach ($submission->form()->controls() as $control) {
            $type = $this->getControlType($control);

            if ($type && is_callable($type->submission ?? null)) {
                call_user_func($type->submission, $control, $submission, $submissionResponse);
            }
        }
    }

    public static function parseTags(string $content, array $data): string
    {
        foreach ($data as $dataField => $value) {
            if (is_null($value)) {
                continue;
            }

            if (is_array($value)) {
                // if multidimensional array
                if (count($value) !== count($value, COUNT_RECURSIVE)) {
                    $value = json_encode($value);
                } else {
                    $value = implode(', ', $value);
                }
            }

            // replace breaklines with <br>
            $value = nl2br((string) $value);

            $tag = '{' . $dataField . '}';
            $content = str_replace($tag, $value, $content);
        }

        // remove any left out tag, unless is a valid json
        $content = preg_replace_callback(
            '/{[^}\n ]*}/',
            fn ($matches) => json_decode($matches[0]) ? $matches[0] : '',
            $content
        );

        return $content;
    }
}
