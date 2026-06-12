/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import { FormAreaIcon } from './components';
import {
    isElement,
    isFormArea,
    isFormField,
    hasFormAreas,
    hasFormFields,
    getFormFields,
    getClosestFormArea
} from './helper';

Vue.events.on('statusIconsNode', ({ origin: Node, result = [] }) => {
    const { node } = Node;
    const error = hasErrors(node);

    if (isFormArea(node) && error) {
        return [...result, { component: FormAreaIcon, error }];
    }

    if (error && (isFormField(node) || (isElement(node) && hasFormFields(node)))) {
        return [...result, { component: FormAreaIcon, error }];
    }

    return result;
});

function hasErrors(node) {
    const closestFormArea = getClosestFormArea(node);

    if (isFormArea(node) && (closestFormArea || hasFormAreas(node))) {
        return 'duplicated-form-area';
    }

    if (isFormField(node) && !closestFormArea) {
        return 'field-outside-form-area';
    }

    if (!closestFormArea && hasFormFields(node) && !hasFormAreas(node) && isElement(node)) {
        return 'contains-fields-outside-form-area';
    }

    if (isFormField(node)) {
        const fields = getFormFields(closestFormArea);
        const controlName = node.props?.control_name;
        const controlNames = fields.map((n) => n.props?.control_name).filter(Boolean);

        if (controlNames.filter((name) => name === controlName).length > 1) {
            return 'duplicated-field-control';
        }
    }

    return false;
}
