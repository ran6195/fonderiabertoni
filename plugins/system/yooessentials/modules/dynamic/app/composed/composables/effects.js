/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { composedField } from '../state';
import { onTransactionWithEffect } from '../helper';
import { composableHoverEffect, composableActiveEffect, composableTypeHoverEffect } from './state';

const allWidgets = (Editor) => Object.values(Editor.widgetRegistry).flat();

const handleActiveEffect = onTransactionWithEffect(composableActiveEffect, (tr, widget) => {
    const { Editor } = tr.state.field(composedField);
    const widgets = allWidgets(Editor);

    widgets.forEach((w) => (w.active = false));

    if (widget) {
        const found = widgets.find((w) => w.id === widget.id);
        if (found) found.active = true;
    }
});

const handleHoverEffect = onTransactionWithEffect(composableHoverEffect, (tr, widget) => {
    const { Editor } = tr.state.field(composedField);
    const widgets = allWidgets(Editor);

    widgets.forEach((w) => (w.highlighted = false));

    if (widget) {
        const found = widgets.find((w) => w.id === widget.id);
        if (found) found.highlighted = true;
    }
});

const handleTypeHoverEffect = onTransactionWithEffect(composableTypeHoverEffect, (tr, type) => {
    const { Editor } = tr.state.field(composedField);
    const widgets = allWidgets(Editor);

    widgets.forEach((w) => (w.highlighted = false));

    if (type) {
        widgets.filter((w) => w.type.name === type.name).forEach((w) => (w.highlighted = true));
    }
});

export default [handleHoverEffect, handleActiveEffect, handleTypeHoverEffect];
