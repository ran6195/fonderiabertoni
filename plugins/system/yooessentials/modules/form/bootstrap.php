<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use YOOtheme\View;
use YOOtheme\Builder;
use ZOOlanders\YOOessentials\Migration;

require_once __DIR__ . '/class_aliases.php';

return [
    'routes' => [
        ['get', Action\ActionController::ACTIONS_URL, Action\ActionController::class . '@actions', ['allowed' => true]],
        ['post', Http\FormSubmissionRequest::SUBMIT_URL, Controller\FormController::class . '@submit', ['allowed' => true]],
        ['post', Controller\FormController::GET_TOKENS_URL, Controller\FormController::class . '@getTokens', ['allowed' => true, 'csrf' => false]],
    ],

    'events' => [
        Http\FormSubmissionRequest::SUBMISSION_EVENT => [
            Action\Listener\HandleFormActions::class => ['process', -10],
        ],

        'customizer.init' => [
            Action\Listener\LoadCustomizerData::class => ['@handle', 5],
            Listener\LoadCustomizerData::class => ['@handle', 10],
        ],
    ],

    'yooessentials-migrations' => [
        Migration\Migration150\MigrateFormActions::class,
        Migration\Migration180\FixFormUploadElementUploadPath::class,
        Migration\Migration180\MigrateFormActions::class,
        Migration\Migration200\MigrateDatabaseActionConnections::class,
        Migration\Migration220\FixFormFieldsetRegression::class,
        Migration\Migration230\MigrateFormMultioptionFields::class,
        Migration\Migration230\RefactorFormFieldsetAsSublayout::class,
        Migration\Migration230\RenameFormActions::class,
        Migration\Migration240\MigrateDatabaseActions::class,
        Migration\Migration300\MigrateFormButton::class,
        Migration\Migration300\MigrateFormConfig::class,
        Migration\Migration300\MigrateFormSource::class,
        Migration\Migration304\RefreshFormId::class,
    ],

    'services' => [
        FormService::class => '',
        Action\ActionManager::class => '',
        Http\FormSubmissionRequest::class => '',
    ],

    'loaders' => [
        'yooessentials-form-actions' => new Action\ActionLoader(),
    ],

    'extend' => [
        View::class => function (View $view) {
            $view->addHelper(Html\HtmlHelper::class);
        },

        Builder::class => function (Builder $builder, $app) {
            $builder->addTransform('render', new FormIdTransform());
            $builder->addTransform('render', new ControlTransform());

            foreach (glob(__DIR__ . '/elements/*/element.php') as $path) {
                $builder->addType('yooessentials_' . basename(dirname($path)), $path);
            }
        },
    ],
];
