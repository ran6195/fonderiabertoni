<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\app;
use YOOtheme\Metadata;

/** @var Metadata $metadata */
$metadata = app(Metadata::class);

if (isset($form->hooks()['onsubmit'])) {
    $metadata->set(
        "script:ye-form-{$form->id()}-onsubmit",
        sprintf(
            "UIkit.util.on(document, 'yooessentials-form:submit', function (e, ctx) {
                var form = ctx.form;
                var data = ctx.data;

                if (form.dataset.formId === '%s') {
                    const onSubmit = function () {%s};

                    if (onSubmit() === false) {
                        e.preventDefault();
                    }
                }
            });",
            $form->id(),
            $form->hooks()['onsubmit']
        ),
        [
            'defer' => true,
            'data-preview' => 'diff'
        ]
    );
}

if (isset($form->hooks()['onsubmitted'])) {
    $metadata->set(
        "script:ye-form-{$form->id()}-onsubmitted",
        sprintf(
            "UIkit.util.on(document, 'yooessentials-form:submitted', function (e, ctx) {
                var form = ctx.form;
                var data = ctx.data;
                var response = ctx.response;

                if (form.dataset.formId === '%s') {
                    %s
                }
            });",
            $form->id(),
            $form->hooks()['onsubmitted']
        ),
        [
            'defer' => true,
            'data-preview' => 'diff'
        ]
    );
}

if (isset($form->hooks()['onvalidationerror'])) {
    $metadata->set(
        "script:ye-form-{$form->id()}-onvalidationerror",
        sprintf(
            "UIkit.util.on(document, 'yooessentials-form:validation-error', function (e, ctx) {
                var form = ctx.form;
                var data = ctx.data;

                if (form.dataset.formId === '%s') {
                    %s
                }
            });",
            $form->id(),
            $form->hooks()['onvalidationerror']
        ),
        [
            'defer' => true,
            'data-preview' => 'diff'
        ]
    );
}

if (isset($form->hooks()['onsubmissionerror'])) {
    $metadata->set(
        "script:ye-form-{$form->id()}-onsubmissionerror",
        sprintf(
            "UIkit.util.on(document, 'yooessentials-form:submission-error', function (e, ctx) {
                var form = ctx.form;
                var data = ctx.data;
                var error = ctx.error;
                var errors = ctx.errors;
                var validation = ctx.validation;

                if (form.dataset.formId === '%s') {
                    %s
                }
            });",
            $form->id(),
            $form->hooks()['onsubmissionerror']
        ),
        [
            'defer' => true,
            'data-preview' => 'diff'
        ]
    );
}

if (isset($form->hooks()['onfieldchange'])) {
    $metadata->set(
        "script:ye-form-{$form->id()}-onfieldchange",
        sprintf(
            "UIkit.util.on(document, 'yooessentials-form:field-change', function (e, ctx) {
                var form = ctx.form;
                var data = ctx.data;
                var field = ctx.field;

                if (form.dataset.formId === '%s') {
                    %s
                }
            });",
            $form->id(),
            $form->hooks()['onfieldchange']
        ),
        [
            'defer' => true,
            'data-preview' => 'diff'
        ]
    );
}
