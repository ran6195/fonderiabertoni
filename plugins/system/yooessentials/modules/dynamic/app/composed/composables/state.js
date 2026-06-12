/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { StateEffect, StateField } from '@yooessentials/codemirror';

export const composableInsertEffect = StateEffect.define();
export const composableHoverEffect = StateEffect.define();
export const composableActiveEffect = StateEffect.define();
export const composableCopyEffect = StateEffect.define();
export const composableDeleteEffect = StateEffect.define();

export const composableTypeHoverEffect = StateEffect.define();

export const composableActiveField = StateField.define({
    create: () => ({}),
    update(v, tr) {
        let next = v;

        for (const e of tr.effects) {
            if (e.is(composableActiveEffect)) {
                next = { ...next, activeWidget: e.value };
            }

            if (e.is(composableDeleteEffect)) {
                next = { ...next, activeWidget: null };
            }

            if (e.is(composableHoverEffect)) {
                next = { ...next, hoveredWidget: e.value };
            }
        }

        return next;
    }
});

export default [composableActiveField];
