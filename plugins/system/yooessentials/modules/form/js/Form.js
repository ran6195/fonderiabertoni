/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { modal } from 'uikit';
import {
    $,
    $$,
    trigger,
    attr,
    removeAttr,
    addClass,
    empty,
    html,
    scrollIntoView
} from 'uikit-util';
import {
    escape,
    createAlertsHtml,
    showSpinner,
    hideSpinner,
    processFormErrors,
    clearValidationErrors,
    showModalErrors
} from './helper.js';

export default {
    props: {
        action: String,
        settings: Object,
        validateAction: String
    },

    data: () => ({
        action: '',
        settings: {},
        disabled: true,
        submitting: false,
        validateAction: ''
    }),

    connected() {
        this.$submitEl = $$('button[type="submit"]', this.$el);
        this.$errorsEl = $('[data-ye-form-errors]', this.$el);
        this.$fieldsEls = Object.fromEntries(
            $$('[data-ye-form-field]', this.$el).map((el) => [el.dataset.yeFormField, el])
        );

        trigger(this.$el, 'form:mounted');
        trigger(document, 'yooessentials-form:mounted', [
            { form: this.$el }
        ]);

        this.enable();
    },

    events: {
        submit(e) {
            e.preventDefault();

            if (this.settings.html5validation && !this.$el.reportValidity()) {
                const data = new FormData(this.$el);

                trigger(this.$el, 'form:validation-error', [{ data }]);
                trigger(document, 'yooessentials-form:validation-error', [
                    { form: this.$el, data }
                ]);
                return;
            }

            this.submit();
        },

        change(e) {
            const data = new FormData(this.$el);

            trigger(this.$el, 'form:field-change', [{ data }]);
            trigger(document, 'yooessentials-form:field-change', [
                { form: this.$el, field: e.target, data }
            ]);
        }
    },

    methods: {
        async submit(moreData) {
            if (this.disabled || this.submitting) {
                return;
            }

            this.submitting = true;

            await this.refreshTokens();

            const data = new FormData(this.$el);

            if (moreData) {
                for (const [key, value] of Object.entries(moreData)) {
                    data.append(key, value);
                }
            }

            const prevented =
                !trigger(this.$el, 'form:submit', [{ data }]) ||
                !trigger(document, 'yooessentials-form:submit', [{ form: this.$el, data }]);

            if (prevented) {
                this.submitting = false;
                return;
            }

            this.sendForm(data);
        },

        async sendForm(data) {
            const spinnerTimer = setTimeout(() => {
                if (this.submitting) {
                    showSpinner(this.$submitEl);
                }
            }, 200);

            try {
                const res = await fetch(this.validateAction || this.action, {
                    method: 'POST',
                    body: data,
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const response = await res.json().catch(() => {
                    throw new Error(`${res.status} ${res.statusText}`);
                });

                if (!response.success) {
                    const { errors, configurationErrors } = processFormErrors({ response });

                    // If no errors were found in the response, add a general error
                    if (errors.length === 0 && configurationErrors.length === 0) {
                        errors.push({ message: 'Unexpected Submission Error' });
                    }

                    this.handleError({ errors, configurationErrors });
                    return;
                }

                trigger(this.$el, 'form:submitted', [{ response, data }]);
                trigger(document, 'yooessentials-form:submitted', [
                    { form: this.$el, response, data }
                ]);

                if (this.validateAction) {
                    this.$el.submit();
                }

                this.resetForm();
            } catch (error) {
                const { errors, configurationErrors } = processFormErrors({
                    statusText: error.message || 'Submission failed, please try again.'
                });
                this.handleError({ errors, configurationErrors, data });
            } finally {
                clearTimeout(spinnerTimer);
                this.submitting = false;
                hideSpinner(this.$submitEl);
            }
        },

        resetFormState() {
            empty(this.$errorsEl);
            clearValidationErrors(this.$fieldsEls);
        },

        clearValidationError(field) {
            if (!field || !(field instanceof Element) || !this.$el.contains(field)) {
                return;
            }
            clearValidationErrors({ field });
        },

        setError(error) {
            this.handleError({
                errors: [error]
            });
        },

        handleError({ errors = [], configurationErrors = [], data } = {}) {
            this.resetFormState();

            // Separate field errors from general errors
            const fieldErrors = [];
            const generalErrors = [];

            for (const error of errors) {
                if (error.field && document.contains(this.$fieldsEls[error.field])) {
                    fieldErrors.push(error);
                } else {
                    generalErrors.push(error);
                }
            }

            // Display validation errors (field styling and inline messages)
            this.displayValidationErrors(fieldErrors);

            // Display consolidated errors and configuration errors
            // Pass field errors as well so they can be shown in modal if modal is enabled
            this.displayErrors({
                errors: generalErrors,
                fieldErrors: fieldErrors,
                configurationErrors
            });

            const payload = { errors, configurationErrors, data };

            trigger(this.$el, 'form:submission-error', [payload]);
            trigger(document, 'yooessentials-form:submission-error', [
                { form: this.$el, ...payload }
            ]);
        },

        displayErrors({ errors = [], fieldErrors = [], configurationErrors = [] }) {
            const inlineErrors = [];
            const modalErrors = [];
            const useModal = this.settings?.errors_display?.modal;

            // Configuration errors are always shown inline (admin-only, potentially sensitive)
            inlineErrors.push(...configurationErrors);

            for (const error of errors) {
                // Errors with trace or details are always shown inline (debug/server info)
                if (error.trace || error.details) {
                    inlineErrors.push(error);
                } else if (useModal) {
                    // Otherwise, use modal if enabled
                    modalErrors.push(error);
                } else {
                    // Otherwise show inline
                    inlineErrors.push(error);
                }
            }

            // If modal is enabled, also add field errors to modal summary
            if (useModal && fieldErrors.length) {
                modalErrors.push(...fieldErrors);
            }

            if (inlineErrors.length) {
                html(this.$errorsEl, createAlertsHtml(inlineErrors));
            }

            if (modalErrors.length) {
                showModalErrors(modalErrors, this.settings, modal);
            }
        },

        displayValidationErrors(errors = []) {
            clearValidationErrors(this.$fieldsEls);

            let scrollTo;

            for (const error of errors) {
                const field = this.$fieldsEls[error.field];

                if (!field || !document.contains(field)) {
                    continue;
                }

                scrollTo ??= field;

                // Always highlight the field with validation error
                addClass($$('[name]', field), 'uk-form-danger');

                // Always display errors inline under the field
                html(
                    $$('[data-ye-form-field-errors]', field),
                    `<ul class="uk-list"><li>${escape(error.message)}</li></ul>`
                );
            }

            if (scrollTo) {
                scrollIntoView(scrollTo);
            }
        },

        enable() {
            this.disabled = false;
            removeAttr(this.$submitEl, 'disabled');
        },

        disable() {
            this.disabled = true;
            attr(this.$submitEl, 'disabled', true);
        },

        resetForm() {
            this.resetFormState();

            if (this.settings.reset_after_submit) {
                this.$el.reset();
            }

            trigger(this.$el, 'reset');
            trigger(document, 'yooessentials-form:reset', [
                { form: this.$el }
            ]);
        },

        async refreshTokens() {
            const { formId, tokensUrl } = this.$el.dataset;

            if (!tokensUrl || !formId) {
                return;
            }

            const data = new FormData();
            data.append('formid', formId);

            try {
                const res = await fetch(tokensUrl, {
                    method: 'POST',
                    body: data,
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const response = await res.json();

                if (response.csrf) {
                    const csrfInput = $('[data-ye-form-csrf-token]', this.$el);

                    if (csrfInput) {
                        csrfInput.name = response.csrf;
                    }
                }

                if (response.hp && response.time) {
                    for (const input of $$('input[type="text"]', this.$el)) {
                        const name = input.getAttribute('name');

                        if (!name) continue;

                        if (/^h[a-f0-9]{8}p$/.test(name)) {
                            input.name = response.hp;
                        } else if (/^h[a-f0-9]{8}p_time$/.test(name)) {
                            input.name = `${response.hp}_time`;
                            input.value = response.time;
                        }
                    }
                }
            } catch (error) {
                console.warn('Failed to refresh form tokens:', error);
            }
        }
    }
};
