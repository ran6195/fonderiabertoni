/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

/* global grecaptcha */

// https://developers.google.com/recaptcha
export default (UIkit) => {
    const initializedForms = new WeakSet();

    UIkit.util.on(document, 'yooessentials-form:mounted', (e, { form }) => {
        if (window.grecaptcha) {
            init(UIkit, form, initializedForms);
        } else {
            UIkit.util.on(window, 'load', () => {
                init(UIkit, form, initializedForms);
            });
        }
    });
};

function init({ yeForm, util: { $, on } }, form, initializedForms) {
    const name = 'recaptcha';
    const fieldName = 'g-recaptcha-response';
    const widget = $('[data-ye-form-captcha="' + name + '"]', form);

    if (!widget || initializedForms.has(form)) {
        return;
    }

    initializedForms.add(form);

    const field = widget.closest('[data-ye-form-field]');
    const type = widget.dataset.type;

    if (type === 'v3') {
        initV3({ yeForm, on, form, widget, fieldName });
    } else if (type === 'v2-invisible') {
        initV2Invisible({ yeForm, on, form, widget, field });
    } else {
        initV2Checkbox({ yeForm, on, form, widget, field, fieldName });
    }
}

function initV2Checkbox({ yeForm, on, form, widget, field, fieldName }) {
    const sitekey = widget.dataset.sitekey;
    const theme = widget.dataset.theme;
    const size = widget.dataset.size;
    const widgetId = grecaptcha.render(widget, {
        size,
        theme,
        sitekey,
        callback: () => {
            yeForm(form).clearValidationError(field);
        }
    });

    on(form, 'form:submit', (e) => {
        const token = grecaptcha.getResponse(widgetId);

        if (!token) {
            e.preventDefault();
            yeForm(form).displayValidationErrors([
                {
                    field: fieldName,
                    message: 'Please complete the reCAPTCHA verification challenge.'
                }
            ]);
        }
    });

    on(form, 'form:submission-error', () => {
        grecaptcha.reset(widgetId);
    });

    on(form, 'reset', () => {
        grecaptcha.reset(widgetId);
    });
}

function initV2Invisible({ yeForm, on, form, widget, field }) {
    const sitekey = widget.dataset.sitekey;
    const theme = widget.dataset.theme;
    const badge = widget.dataset.badge;
    const widgetId = grecaptcha.render(widget, {
        theme,
        badge,
        sitekey,
        size: 'invisible',
        callback: () => {
            yeForm(form).clearValidationError(field);
            yeForm(form).submit();
        }
    });

    on(form, 'form:submit', (e) => {
        e.preventDefault();
        grecaptcha.execute(widgetId);
    });

    on(form, 'form:submission-error', () => {
        grecaptcha.reset(widgetId);
    });

    on(form, 'reset', () => {
        grecaptcha.reset(widgetId);
    });
}

function initV3({ yeForm, on, form, widget, fieldName }) {
    const sitekey = widget.dataset.sitekey;
    const action = widget.dataset.action;

    on(form, 'form:submit', (e, ctx) => {
        if (!ctx.data.get(fieldName)) {
            e.preventDefault();

            grecaptcha.ready(() => {
                grecaptcha.execute(sitekey, { action }).then((token) => {
                    yeForm(form).submit({
                        [fieldName]: token
                    });
                });
            });
        }
    });
}
