/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

/* global turnstile */
// https://developers.cloudflare.com/turnstile
export default (UIkit) => {

    UIkit.util.on(document, 'yooessentials-form:mounted', (e, { form }) => {
        if (window.turnstile) {
            init(UIkit, form);
        } else {
            UIkit.util.on(window, 'load', () => {
                init(UIkit, form);
            });
        }
    });

};

function init({ yeForm, util: { $, on } }, form) {

    const name = 'turnstile';
    const fieldName = 'cf-turnstile-response';

    const widget = $('[data-ye-form-captcha="' + name + '"]', form);

    if (!widget) {
        return;
    }

    const field = widget.closest('[data-ye-form-field]');

    const isVisible = widget.dataset.appearance !== 'execute';

    turnstile.render(widget, {
        sitekey: widget.dataset.sitekey,
        execution: isVisible ? 'render' : 'execute',
        callback: () => {
            yeForm(form).clearValidationError(field);
        },
        'error-callback': () => {
            yeForm(form).setError({
                field: fieldName,
                message: 'Captcha verification failed.'
            });
        }
    });

    on(form, 'form:submit', (e) => {
        const token = turnstile.getResponse(widget);

        if (!token) {
            e.preventDefault();
        }

        if (!isVisible) {
            turnstile.execute(widget, {
                callback: () => {
                    yeForm(form).submit();
                }
            });
        }
    });

    on(form, 'form:submission-error', () => {
        turnstile.reset(widget);
    });

    on(form, 'form:reset', () => {
        turnstile.reset(widget);
    });
};
