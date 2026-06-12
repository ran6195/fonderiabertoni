/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

/* global hcaptcha */

// https://docs.hcaptcha.com/configuration
export default (UIkit) => {
    const initializedForms = new WeakSet();

    UIkit.util.on(document, 'yooessentials-form:mounted', (e, { form }) => {
        if (window.hcaptcha) {
            init(UIkit, form, initializedForms);
        } else {
            UIkit.util.on(window, 'load', () => {
                init(UIkit, form, initializedForms);
            });
        }
    });
};

function init({ yeForm, util: { $, on } }, form, initializedForms) {
    const name = 'hcaptcha';
    const fieldName = 'h-captcha-response';
    const widget = $('[data-ye-form-captcha="' + name + '"]', form);

    if (!widget || initializedForms.has(form)) {
        return;
    }

    initializedForms.add(form);

    const field = widget.closest('[data-ye-form-field]');
    const sitekey = widget.dataset.sitekey;
    const size = widget.dataset.size;
    const theme = widget.dataset.theme;
    const hl = widget.dataset.hl;
    const isInvisible = size === 'invisible';
    const widgetId = hcaptcha.render(widget, {
        sitekey,
        size,
        theme,
        hl,
        callback: () => {
            yeForm(form).clearValidationError(field);
        }
    });

    on(form, 'form:submit', (e) => {
        const token = hcaptcha.getResponse(widgetId);

        if (!token) {
            e.preventDefault();

            if (isInvisible) {
                hcaptcha
                    .execute(widgetId, { async: true })
                    .then(() => {
                        yeForm(form).submit();
                    })
                    .catch(() => {
                        yeForm(form).setError({
                            field: fieldName,
                            message: 'Captcha verification failed.'
                        });
                    });
            } else {
                yeForm(form).setError({
                    field: fieldName,
                    message: 'Please complete the captcha verification challenge.'
                });
            }
        }
    });

    on(form, 'form:submission-error', () => {
        hcaptcha.reset(widgetId);
    });

    on(form, 'reset', () => {
        hcaptcha.reset(widgetId);
    });
}
