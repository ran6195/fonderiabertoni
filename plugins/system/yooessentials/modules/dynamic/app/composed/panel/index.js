/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import { showPanel, EditorView } from '@yooessentials/codemirror';
import Panel from './Panel.vue';
import { composedField } from '../state';

export default [
    showPanel.of((view) => {
        const { types, sources, Editor } = view.state.field(composedField);

        const vm = new Vue({
            parent: Editor,
            extends: Panel,
            propsData: { view, types, sources }
        }).$mount();

        return {
            dom: vm.$el,
            destroy() {
                vm.$destroy();
            }
        };
    }),
    EditorView.theme({
        '.cm-panels': {
            position: 'inherit',
            zIndex: '0'
        },
        '.cm-panels-bottom': {
            padding: '8px',

            '& .ye-cm-panel-label': {
                height: '16px',
                padding: '0 4px',
                lineHeight: 'inherit',
                fontSize: '9px',
                borderRadius: '3px',
                outline: 'inherit',
                display: 'inline-flex',
                alignItems: 'center',
                cursor: 'default',
                border: '1px solid #cacaca',
                color: '#777',
                overflow: 'visible',
                boxSizing: 'border-box',
                fontFamily: 'Montserrat, "Helvetica Neue", Arial, sans-serif',

                '& .uk-button.uk-disabled': {
                    '&, & .uk-text-meta': {
                        color: '#bbb'
                    }
                }
            }
        }
    })
];
