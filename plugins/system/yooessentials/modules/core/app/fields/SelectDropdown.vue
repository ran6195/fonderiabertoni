<template>
    <input v-if="attributes.disabled" disabled class="uk-select" :value="selectedText" />

    <div v-else>
        <div class="uk-inline uk-width-1-1">
            <a
                v-if="clearable && hasSelection"
                class="uk-position-center-right uk-position-small uk-icon-link"
                tabindex="-1"
                uk-icon="close"
                @click.prevent="clear"
            ></a>
            <div
                :class="[
                    clearable && hasSelection ? 'uk-input' : 'uk-select',
                    'uk-cursor-default',
                    attributes.class,
                    { 'uk-form-danger': error }
                ]"
                :style="field.multi && hasSelection ? 'height: auto; min-height: 40px;' : ''"
                @click.prevent="open"
                @keydown.down.prevent="open"
                @keydown.enter.prevent="open"
                @keydown.space.prevent="open"
            >
                <template v-if="field.multi">
                    <div
                        class="uk-flex uk-height-1-1"
                        style="
                            display: flex-inline;
                            flex-wrap: wrap;
                            gap: 5px;
                            padding: 7px 20px 7px 0;
                        "
                    >
                        <button
                            v-for="tag in resolvedTags"
                            :key="tag.value"
                            class="uk-button uk-button-small uk-button-secondary"
                            @click.stop.prevent="unselect(tag.value)"
                            v-text="tag.text"
                        ></button>
                    </div>
                </template>
                <div v-else-if="hasSelection" class="uk-disabled uk-text-nowrap uk-overflow-hidden">
                    {{ selectedText }}
                </div>
                <div v-if="!hasSelection" class="uk-disabled uk-text-muted">
                    {{ field.placeholder }}
                </div>
            </div>
        </div>
        <span v-if="error" class="uk-text-danger uk-text-small">{{ error }}</span>
    </div>
</template>

<script>
import api from '@yootheme/api';
import fields from '@yootheme/fields';
import { keyBy } from '../util';
import { isObject, isUndefined } from 'uikit-util';
import { DropdownList } from '../components';

export default {
    name: 'SelectDropdown',

    extends: fields.components.FieldText,

    data: () => ({
        error: '',
        entries: []
    }),

    computed: {
        selected: {
            get() {
                if (this.field.multi) {
                    return Array.isArray(this.value) ? this.value : [];
                }

                if (!isUndefined(this.value)) {
                    return this.value;
                }

                return this.attributes.multiple ? [] : '';
            },

            set(value) {
                this.value = value;
            }
        },

        selectedArray() {
            return Array.isArray(this.value) ? this.value : [];
        },

        resolvedTags() {
            const entries = keyBy(this.entries, 'value');
            return this.selectedArray.map((v) => ({
                value: v,
                text: entries?.[v]?.text ?? v
            }));
        },

        clearable() {
            return this.field.clearable || false;
        },

        hasSelection() {
            if (this.field.multi) {
                return Array.isArray(this.value) && this.value.length > 0;
            }
            return !isUndefined(this.value);
        },

        selectedText() {
            const entries = keyBy(this.entries, 'value');
            if (this.field.multi) {
                const arr = this.selectedArray;
                return arr.map((v) => entries?.[v]?.text ?? v).join(', ');
            }
            return entries?.[this.selected]?.text;
        }
    },

    created() {
        if (this.field.options) {
            this.entries = this.flattenOptions(this.field.options);
        }
    },

    methods: {
        async open() {
            const isMulti = this.field.multi;

            const value = await api.uikit.promptDropdown(
                {
                    functional: true,
                    render: (h, { listeners }) =>
                        h(DropdownList, {
                            props: {
                                multi: isMulti,
                                selected: this.selected,
                                maxHeight: this.field.dropsize,
                                entries: this.entries
                            },
                            on: isMulti
                                ? {
                                      toggle: (newValue) => {
                                          this.selected = newValue;
                                      }
                                  }
                                : {
                                      resolve: (item) => {
                                          listeners.resolve(item);
                                      }
                                  }
                        })
                },
                {},
                this.$el,
                { classes: 'yo-dropdown', flip: false }
            );

            if (!isMulti && !isUndefined(value)) {
                this.selected = value;
            }
        },

        clear() {
            this.value = this.field.multi ? [] : undefined;
        },

        unselect(value) {
            this.selected = this.selectedArray.filter((v) => v !== value);
        },

        flattenOptions(options = {}, group = '') {
            // Array format: items are already { text, value } objects;
            // a nested group is expressed as { text, group: [...] }
            if (Array.isArray(options)) {
                return options.reduce((carry, option) => {
                    return [
                        ...carry,
                        ...(option.group
                            ? this.flattenOptions(option.group, option.text)
                            : [{ ...option, group }])
                    ];
                }, []);
            }

            // Object format: key = label text, value = option value;
            // a nested object signals a group whose label is the key
            return Object.keys(options).reduce((carry, key) => {
                const option = options[key];
                return [
                    ...carry,
                    ...(isObject(option)
                        ? this.flattenOptions(option, key)
                        : [{ text: key, value: option, group }])
                ];
            }, []);
        }
    }
};
</script>
