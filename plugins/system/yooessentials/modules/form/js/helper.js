/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { $ as select, $$ as selectAll, addClass, removeClass, empty, on } from 'uikit-util';

export const escape = (text) => {
    if (text == null) return '';

    const el = document.createElement('div');
    el.textContent = text;
    return el.innerHTML;
};

/**
 * Formats trace frames into a readable string
 * @param {Object} errorTrace - The error trace object containing frames
 * @returns {string} Formatted trace frames
 */
export const formatTraceFrames = (errorTrace) => {
    if (!errorTrace?.frames?.length) {
        return '';
    }

    return errorTrace.frames.map((frame, idx) => `${idx}. ${escape(frame.display)}`).join('\n');
};

/**
 * Creates additional content for errors with details or trace
 * @param {Object} error - The error object
 * @returns {string} HTML string for error details/trace
 */
export const createErrorDetailsContent = (error) => {
    let content = '';

    if (error.details) {
        content += `<p class="uk-margin">${escape(error.details)}</p>`;
    }

    if (error.trace) {
        const rootCause = error.trace.rootCause;
        const frameCount = error.trace.frameCount || 0;

        content += `<div>
            <p class="uk-margin-small-vertical uk-text-small uk-text-muted">
                <strong>Error location:</strong> ${escape(rootCause?.display || 'unknown')}
            </p>`;

        if (frameCount > 1) {
            content += `<details class="uk-margin-top-small">
                <summary class="uk-text-small uk-link">View full stack trace (${frameCount} frames)</summary>
                <pre class="uk-margin-small uk-padding-small uk-background-muted uk-text-xsmall" style="border-left: 3px solid #ccc; overflow-x: auto; max-height: 200px;"><code>${formatTraceFrames(error.trace)}</code></pre>
            </details>`;
        }

        content += '</div>';
    }

    return content;
};

/**
 * Creates a UIKit alert HTML for a single error
 * @param {Object} error - The error object
 * @param {Object} options - Alert options (alertClass, showClose)
 * @returns {string} HTML string for the alert
 */
export const createAlertHtml = (error, options = {}) => {
    const { alertClass = 'uk-alert-danger', showClose = true } = options;

    const titleContent = error.title ? `<b>${escape(error.title)}</b><br/>` : '';
    const closeButton = showClose ? '<a class="uk-alert-close" uk-close></a>' : '';

    // Build additional content based on error properties
    const additionalContent = createErrorDetailsContent(error);

    return `<div class="${alertClass} uk-margin-top uk-text-small" uk-alert>
        ${closeButton}
        <p>${titleContent}${escape(error.message)}</p>
        ${additionalContent}
    </div>`;
};

/**
 * Creates multiple UIKit alerts HTML for an array of errors
 * @param {Array} errors - Array of error objects
 * @param {Object} options - Alert options
 * @returns {string} HTML string for all alerts
 */
export const createAlertsHtml = (errors, options = {}) => {
    return errors.map((error) => createAlertHtml(error, options)).join('');
};

/**
 * Creates a list item for modal error display
 * @param {Object|string} error - The error object or string
 * @returns {string} HTML string for the list item
 */
export const createErrorListItem = (error) => {
    if (error && typeof error === 'object') {
        const title = error.title || null;
        const message = 'message' in error && error.message != null ? error.message : String(error);
        return title ? `${escape(title)}: ${escape(message)}` : escape(message);
    }

    return escape(String(error));
};

/**
 * Creates an error list HTML for modal display
 * @param {Array} errors - Array of error objects
 * @returns {string} HTML string for the error list
 */
export const createErrorList = (errors) => {
    const errorMessages = errors.map(createErrorListItem);
    return `<ul class="uk-list">${errorMessages.map((e) => `<li>${e}</li>`).join('')}</ul>`;
};

/**
 * Shows spinner on submit buttons
 * @param {Array|NodeList} submitButtons - The submit buttons to show spinner on
 */
export const showSpinner = (submitButtons) => {
    for (const btn of submitButtons) {
        addClass(select('.ye-form--btn-content', btn), 'uk-invisible');
        removeClass(select('.ye-form--btn-spinner', btn), 'uk-hidden');
    }
};

/**
 * Hides spinner on submit buttons
 * @param {Array|NodeList} submitButtons - The submit buttons to hide spinner on
 */
export const hideSpinner = (submitButtons) => {
    for (const btn of submitButtons) {
        removeClass(select('.ye-form--btn-content', btn), 'uk-invisible');
        addClass(select('.ye-form--btn-spinner', btn), 'uk-hidden');
    }
};

/**
 * Processes form response errors into standardized error objects
 * @param {Object} params - Error processing parameters
 * @param {Object} params.response - The response object from the server
 * @param {string} params.statusText - Status text for fallback error
 * @returns {Object} Object with errors and configurationErrors arrays
 */
export const processFormErrors = ({ response, statusText }) => {
    const rawErrors = response?.errors ?? [
        statusText || 'Submission failed, please try again or contact us about this issue.'
    ];

    const errors = rawErrors.map((error) =>
        typeof error === 'string'
            ? {
                  title: 'Submission failed',
                  message: error
              }
            : error
    );

    const configurationErrors = response?.configuration_errors ?? [];

    return { errors, configurationErrors };
};

/**
 * Clears validation error styling and content from form fields
 * @param {Object} fields - Object mapping field names to field elements
 */
export const clearValidationErrors = (fields) => {
    for (const field of Object.values(fields)) {
        removeClass(selectAll('[name]', field), 'uk-form-danger');
        empty(selectAll('[data-ye-form-field-errors]', field));
    }
};

/**
 * Shows form errors in a modal dialog
 * @param {Array} errors - Array of error objects to display
 * @param {Object} settings - Form settings object
 * @param {Object} modal - Modal service object
 */
export const showModalErrors = (errors, settings, modal) => {
    let content = settings.errors_display?.modal_content || '';

    if (content.indexOf('{errors}') === -1) {
        content = '{errors}';
    }

    content = content.replace('{errors}', createErrorList(errors));

    const { dialog: instance } = modal.alert(content);

    on(instance.$el, 'beforeshow', () => {
        if (settings.errors_display?.modal_center) {
            addClass(instance.panel, 'uk-margin-auto-vertical');
        }
    });
};
