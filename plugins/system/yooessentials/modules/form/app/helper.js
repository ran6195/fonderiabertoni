/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import essentials from 'yooessentials';
import { flattenChildren } from '@yooessentials/util';

export function isFormArea(node) {
    return node?.type === 'yooessentials_form';
}

export function isFormField(node) {
    return Boolean(essentials.yoo.Builder.types[node?.type]?.submittable);
}

export function isElement(node) {
    return !isFormArea(node) && Boolean(essentials.yoo.Builder.types[node?.type]?.element);
}

export function hasFormAreas(node) {
    return Boolean(getFormAreas(node).length);
}

export function hasFormFields(node) {
    return Boolean(getFormFields(node, essentials.yoo.Builder).length);
}

export function getFormAreas(node, includeFragments = true) {
    return flattenChildren(node, includeFragments).filter(isFormArea);
}

export function getFormFields(node) {
    return flattenChildren(node).filter(isFormField);
}

export function getClosestFormArea(node) {
    node = essentials.yoo?.Builder?.adjacentOf || essentials.yoo?.Builder?.parent(node);

    while (node && !isFormArea(node)) {
        node = essentials.yoo?.Builder?.parent(node);
    }

    return node;
}

export function findSidebarClosestPanel(cb) {
    const stack = essentials.yoo?.Sidebar?.stack || [];

    for (let i = stack.length - 1; i >= 0; i--) {
        const panel = stack[i];

        if (cb(panel) === true) {
            return panel;
        }
    }

    return null;
}
