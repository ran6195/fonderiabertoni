<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use function YOOtheme\app;
use YOOtheme\Url;
use YOOtheme\Builder;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Form\Action\ActionInstance;
use ZOOlanders\YOOessentials\Form\Action\ActionManager;

class Form
{
    protected Builder $builder;

    public function __construct(protected string $id, protected array $config = [])
    {
        $this->builder = app(Builder::class);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function csrf(): string
    {
        /** @var FormSubmissionRequest $submission */
        $submission = app(FormSubmissionRequest::class);

        return $submission->csrfFormToken;
    }

    public function config(): array
    {
        return $this->config;
    }

    public function setConfig(array $config): self
    {
        $this->config = $config;

        return $this;
    }

    public function hooks(): array
    {
        return $this->config['hooks'] ?? [];
    }

    public function settings(): array
    {
        return $this->config['settings'] ?? [];
    }

    public function setting(?string $key = null, $default = null)
    {
        return $key ? ($this->config['settings'][$key] ?? $default) : $this->settings();
    }

    public function controls(): array
    {
        return $this->config['controls'] ?? [];
    }

    public function control(string $name): array
    {
        foreach ($this->controls() as $control) {
            $controlName = $control['name'] ?? false;
            if ($controlName !== $name) {
                continue;
            }

            return $control;
        }

        return [];
    }

    public function hasActions(): bool
    {
        return count($this->actions()) > 0;
    }

    public function actionUrl(): string
    {
        if ($this->hasExternalActionUrl()) {
            return $this->setting('action_url');
        }

        return Url::route(FormSubmissionRequest::SUBMIT_URL);
    }

    public function validationActionUrl(): string
    {
        if ($this->hasExternalActionUrl()) {
            return Url::route(FormSubmissionRequest::SUBMIT_URL);
        }

        return '';
    }

    public function actionMethod(): string
    {
        if ($this->hasExternalActionUrl()) {
            return $this->setting('action_method');
        }

        return 'POST';
    }

    public function hasExternalActionUrl(): bool
    {
        return ($this->setting('override_action_url') ?? false) && strlen($this->setting('action_url') ?? '') > 0;
    }

    public function hasAction(string $action): bool
    {
        $actions = $this->actionsByType()[$action] ?? [];

        return count(
            array_filter($actions, fn (?ActionInstance $action) => $action && $action->shouldRun())
        ) > 0;
    }

    /**
     * @param string $action
     * @return ActionInstance[]
     */
    public function actionConfigs(string $action): array
    {
        return $this->actionsByType()[$action] ?? [];
    }

    /**
     * @return ActionInstance[]
     */
    public function actions(): array
    {
        /** @var ActionManager $actionManager */
        $actionManager = app(ActionManager::class);

        $actions = array_map(
            fn ($config) => $actionManager->actionFromConfig((array) $config),
            $this->config['actions'] ?? []
        );

        $actions = array_filter($actions, fn (ActionInstance $action) => ($action->config()['status'] ?? true) !== 'disabled');

        foreach ($actions as $action) {
            $action->setForm($this);
        }

        return $actions;
    }

    /**
     * @return ActionInstance[][]
     */
    public function actionsByType(): array
    {
        return array_reduce(
            $this->actions(),
            function ($carry, ActionInstance $action) {
                $carry[$action->action()->name()][$action->id()] = $action;

                return $carry;
            },
            []
        );
    }
}
