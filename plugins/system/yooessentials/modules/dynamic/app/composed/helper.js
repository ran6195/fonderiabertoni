/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { uuid } from '@yooessentials/util';
import { EditorState } from '@yooessentials/codemirror';

// Produces a 4 lowercase word-char ID. MatchDecorator regexps in type classes
// use \w{4} to match these — update both if the length ever changes.
export const generateId = () => uuid(4).toLowerCase();
export const findEffect = (tr, effect) => tr.effects.find((e) => e.is(effect));
export const findAnnotation = (tr, annotation) => tr.annotations.find((a) => a.type === annotation);

export function onTransactionWithEffect(effect, cb) {
    return EditorState.transactionFilter.of((tr) => {
        const matched = findEffect(tr, effect);

        if (matched) {
            return [tr, cb(tr, matched?.value)].filter(Boolean);
        }

        return [tr];
    });
}

export function getSelectedText(state) {
    return state.sliceDoc(state.selection.main.from, state.selection.main.to);
}
