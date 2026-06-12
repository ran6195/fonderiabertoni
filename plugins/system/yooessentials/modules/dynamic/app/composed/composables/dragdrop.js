/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { Decoration, EditorView, StateField, StateEffect } from '@yooessentials/codemirror';
import { composedField } from '../state';
import { storeTemp } from './input';

// Module-level: intentional — cross-editor drag needs a shared reference
// so the target view's drop handler can access the widget from the source view.
let draggedWidget = null;

const composableDraggingEffect = StateEffect.define({
    map: ({ from, to }, change) => ({ from: change.mapPos(from), to: change.mapPos(to) })
});

const draggingMark = Decoration.mark({ class: 'ye-cm-widget-dragged' });

const draggingField = StateField.define({
    create() {
        return Decoration.none;
    },
    update(dragged, tr) {
        dragged = dragged.map(tr.changes);

        for (let e of tr.effects) {
            if (e.is(composableDraggingEffect)) {
                if (e.value) {
                    return Decoration.set(draggingMark.range(e.value.from, e.value.to));
                } else {
                    return Decoration.none;
                }
            }
        }

        return dragged;
    },
    provide: (f) => EditorView.decorations.from(f)
});

const events = EditorView.domEventObservers({
    dragstart(e, view) {
        const id = e.target.closest('[data-widget-id]')?.dataset.widgetId;
        if (!id) return;

        const { Editor } = view.state.field(composedField);
        const widget = Editor.widgetRegistry[id]?.[0];

        if (widget?.type) {
            storeTemp(widget.id, widget.type, widget.value);
            draggedWidget = widget;
        }
    },
    dragend() {
        draggedWidget = null;
    },
    drop(e, view) {
        if (!draggedWidget) {
            return;
        }

        const widget = draggedWidget;
        draggedWidget = null;

        setTimeout(() => {
            if (view === widget.view) {
                view.dispatch({
                    selection: {
                        anchor: widget.to
                    }
                });
            } else {
                view.dispatch({
                    selection: {
                        anchor: view.state.selection?.ranges?.[0]?.to
                    }
                });
            }
        }, 1);
    }
});

export { composableDraggingEffect };

export default [draggingField, events];
