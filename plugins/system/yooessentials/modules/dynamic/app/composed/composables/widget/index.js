/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { ViewPlugin } from '@yooessentials/codemirror';
import { on } from 'uikit-util';
import { composableActiveEffect, composableActiveField } from '../state';
import theme from './theme';
import tooltip from './tooltip';

const delegatedListeners = ViewPlugin.define((view) => {
    const keydownOff = on(window, 'keydown', (e) => {
        if (e.key !== 'Escape') return;
        const { activeWidget } = view.state.field(composableActiveField);
        if (activeWidget) {
            view.dispatch({ effects: composableActiveEffect.of(null) });
        }
    });

    const clickOff = on(window, 'click', (e) => {
        const { activeWidget } = view.state.field(composableActiveField);
        if (activeWidget && !e.target.closest('.cm-tooltip-widget')) {
            view.dispatch({ effects: composableActiveEffect.of(null) });
        }
    });

    return {
        destroy() {
            keydownOff();
            clickOff();
        }
    };
});

export default [theme, tooltip, delegatedListeners];
