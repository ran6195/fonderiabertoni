<template>
    <div></div>
</template>

<script>
import Vue from 'vue';
import {
    html,
    keymap,
    history,
    historyKeymap,
    EditorView,
    EditorState,
    createEditor,
    syntaxHighlighting,
    defaultHighlightStyle
} from '@yooessentials/codemirror';
import composables from './composables';
import multiline, { toggleMultiline } from './multiline';
import theme from './theme';
import { findAnnotation, onTransactionWithEffect } from './helper';
import { focusEffect, composedField, silentUpdateAnnotation, freezeEffect } from './state';

export default {
    name: 'ComposedEditor',

    provide() {
        return {
            Editor: this,
            $field: this.field
        };
    },

    props: {
        value: {
            type: String,
            required: true
        },
        sources: {
            type: Object,
            required: true
        },
        conditions: {
            type: Object,
            required: true
        },
        field: {
            type: Object,
            required: true
        },
        multiline: {
            type: Boolean,
            default: false
        }
    },

    data: () => ({
        frozen: false,
        selection: null,
        widgetRegistry: {}
    }),

    created() {
        this.$watch('multiline', () => toggleMultiline(this.cm));
    },

    mounted() {
        this.cm = createEditor({
            parent: this.$el,
            value: this.value,
            selection: { anchor: this.value?.length || 0 },
            onChange: (value, update) => {
                // if no changes do not emit
                if (value === this.value) {
                    return;
                }

                this.$emit('change', update);

                // if silent update do not emit
                if (update.transactions?.some((tr) => findAnnotation(tr, silentUpdateAnnotation))) {
                    return;
                }

                this.$emit('input', value);
            },
            setup: [
                theme,
                html(),
                history(),
                keymap.of(historyKeymap),
                syntaxHighlighting(defaultHighlightStyle, { fallback: true }),
                EditorView.focusChangeEffect.of((state, focus) => {
                    return focusEffect.of(focus);
                }),
                composables,
                composedField.init(() => ({
                    types: [],
                    orphans: [],
                    showingOptions: false,
                    Editor: this,
                    sources: this.sources,
                    conditions: this.conditions
                })),
                multiline(this.multiline), // must go after Composables
                EditorState.transactionExtender.of((tr) => {
                    this.$emit('transaction', tr);
                }),
                EditorView.updateListener.of((update) => {
                    this.selection = update.state.selection;
                    this.$emit('update', update);
                }),
                onTransactionWithEffect(freezeEffect, (tr, freeze) => {
                    this.frozen = freeze;
                })
            ]
        });
    },

    destroyed() {
        this.cm.destroy();
    },

    methods: {
        registerWidget(widget) {
            if (this.widgetRegistry[widget.id]) {
                this.widgetRegistry[widget.id].push(widget);
            } else {
                Vue.set(this.widgetRegistry, widget.id, [widget]);
            }
        },

        unregisterWidget(widget) {
            const list = this.widgetRegistry[widget.id];
            if (!list) return;
            const idx = list.indexOf(widget);
            if (idx !== -1) list.splice(idx, 1);
            if (list.length === 0) Vue.delete(this.widgetRegistry, widget.id);
        }
    }
};
</script>
