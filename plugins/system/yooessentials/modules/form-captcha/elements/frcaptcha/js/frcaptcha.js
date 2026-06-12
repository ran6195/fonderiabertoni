/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { WidgetInstance } from 'friendly-challenge';

// https://docs.friendlycaptcha.com/#/widget_api
export default (UIkit) => {
    const initializedForms = new WeakSet();
    const name = 'frcaptcha';
    const fieldName = 'frc-captcha-solution';
    const endpoints = {
        global: 'https://api.friendlycaptcha.com/api/v1/puzzle',
        eu: 'https://eu-api.friendlycaptcha.eu/api/v1/puzzle'
    };

    UIkit.util.on(document, 'yooessentials-form:mounted', (e, { form }) => {
        const widget = UIkit.util.$('[data-ye-form-captcha="' + name + '"]', form);

        if (!widget || initializedForms.has(form)) {
            return;
        }

        initializedForms.add(form);

        const field = widget.closest('[data-ye-form-field]');
        const endpoint = widget.dataset.endpoint || 'global';
        const language = widget.dataset.lang || undefined;
        const startMode = widget.dataset.start || 'none';
        const sitekey = widget.dataset.sitekey;
        let pendingSubmit = false;

        const instance = new WidgetInstance(widget, {
            sitekey,
            language,
            startMode,
            solutionFieldName: fieldName,
            puzzleEndpoint: endpoints[endpoint],
            doneCallback: () => {
                UIkit.yeForm(form).clearValidationError(field);

                if (pendingSubmit) {
                    pendingSubmit = false;
                    UIkit.yeForm(form).submit();
                }
            },
            errorCallback: () => {
                UIkit.yeForm(form).setError({
                    field: fieldName,
                    message: 'Captcha verification failed.'
                });
            }
        });

        UIkit.util.on(form, 'form:submit', (event) => {
            if (!instance.valid) {
                event.preventDefault();

                pendingSubmit = true;
                instance.start();
            }
        });

        UIkit.util.on(form, 'form:submission-error', () => {
            pendingSubmit = false;
            instance.reset();
        });

        UIkit.util.on(form, 'reset', () => {
            pendingSubmit = false;
            instance.reset();
        });
    });
};
