<script>
import api from '@yootheme/api';
import http from '@yootheme/http';
import { debounce, keyBy } from '../util';
import { DropdownList } from '../components';
import SelectDropdownField from './SelectDropdown.vue';
import { isArray, isString, isUndefined } from 'uikit-util';

const cache = new Map();

export default {
    name: 'SelectDropdownAsync',

    extends: SelectDropdownField,

    inject: ['Fields'],

    data: () => ({
        fetching: false,
        lastFetched: null
    }),

    computed: {
        // required fields, triggers fetching
        watching() {
            return this.field.watch?.split(',') || [];
        },
        // not required, triggers fetching
        observing() {
            return this.field.observe?.split(',') || [];
        },
        selectedText() {
            const entries = keyBy(this.entries, 'value');
            if (this.field.multi) {
                const arr = this.selectedArray;
                const text = arr.map((v) => entries?.[v]?.text ?? v).join(', ');
                return this.fetching ? `${text} ...` : text;
            }
            const text = entries?.[this.selected]?.text || this.metadata.name || this.selected;

            if (this.fetching) {
                return `${text} ...`;
            }

            return text;
        },
        metadata() {
            return this.values._meta?.fields?.[this.field.name] || {};
        }
    },

    mounted() {
        if (this.attributes?.disabled) {
            this.$watch('attributes.disabled', (disabled) => {
                disabled || this.fetch();
            });
        }

        this.watching.forEach((value) => {
            this.$watch(
                `values.${value}`,
                debounce(() => {
                    this.fetch({}, true);
                }, 100)
            );
        });

        this.observing.forEach((value) => {
            this.$watch(
                `values.${value}`,
                debounce(() => {
                    this.fetch({}, true);
                }, 100)
            );
        });

        if (this.watching.length) {
            return;
        }

        if (this.field.autoSelect && !this.selected) {
            this.fetch().then(() => {
                if (this.entries.length === 1) {
                    this.selected = this.entries[0].value;
                }
            });
        }
    },

    methods: {
        async open() {
            if (this.fetching) {
                return;
            }

            for (const watch of this.watching) {
                const watchedValue = this.values[watch];

                if (!watchedValue) {
                    const fieldsList = this.flattenFields(this.Fields.fieldset);
                    const label = fieldsList[watch]?.label || watch;

                    this.error = `${label} must be specified`;
                    return;
                }
            }

            await this.fetch();

            if (this.error) {
                return;
            }

            const isMulti = this.field.multi;
            const searchHandler = debounce((val) => {
                this.fetch({ query: val }, true);
            }, 300);

            const value = await api.uikit.promptDropdown(
                {
                    functional: true,
                    render: (h, { listeners }) =>
                        h(DropdownList, {
                            props: {
                                multi: isMulti,
                                async: true,
                                entries: this.entries,
                                selected: this.selected,
                                fetching: this.fetching,
                                maxHeight: this.field.dropsize,
                                showPagination: !isMulti && this.field.paginated
                            },
                            on: {
                                search: searchHandler,
                                ...(isMulti
                                    ? {
                                          toggle: (newValue) => {
                                              this.selected = newValue;
                                          }
                                      }
                                    : {
                                          previous: () => {
                                              this.fetch({ prevPage: true }, true);
                                          },
                                          next: () => {
                                              this.fetch({ nextPage: true }, true);
                                          },
                                          resolve: (item) => {
                                              listeners.resolve(item);
                                          }
                                      })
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

        fetch(params = {}, force = false) {
            const msSinceLastFetch = Date.now() - this.lastFetched;

            if (!force && msSinceLastFetch < 20000) {
                return Promise.resolve();
            }

            params = { ...params, ...(this.field.params || {}) };
            this.$trigger('yooessentials-resolve-field-argument', params);

            const cacheKey = `${this.field.endpoint}?${new URLSearchParams(params).toString()}`;

            // Check if we have cached entries
            if (!force && cache.has(cacheKey)) {
                this.entries = cache.get(cacheKey);
                return Promise.resolve(this.entries);
            }

            this.error = false;
            this.fetching = true;

            return http(this.field.endpoint)
                .post(params)
                .json()
                .then((options) => {
                    if (isArray(options)) {
                        const staticEntries = this.field.options
                            ? this.flattenOptions(this.field.options)
                            : [];
                        this.entries = [...staticEntries, ...this.flattenOptions(options)];
                        this.lastFetched = Date.now();

                        if (this.entries.length) {
                            cache.set(cacheKey, this.entries);
                        }
                    } else {
                        this.error = isString(options) ? options : 'Invalid Options';
                        this.entries = [];
                        cache.delete(cacheKey);
                    }

                    this.fetching = false;
                    return options;
                })
                .catch((e) => {
                    if (e instanceof SyntaxError) {
                        this.error = e.message;
                    } else if (e.status === 404) {
                        this.error = 'Endpoint not found: ' + e?.response?.url;
                    } else if (e.status === 400) {
                        this.error = e.message || e.text;
                    }

                    this.entries = [];
                    cache.delete(cacheKey);
                    this.fetching = false;
                });
        },

        flattenFields(obj, result = {}) {
            const fields = obj?.fields;

            if (!fields) {
                return result;
            }

            for (const key in fields) {
                const field = fields[key];

                if (field.fields) {
                    this.flattenFields(field, result);
                } else {
                    result[key] = field;
                }
            }

            return result;
        }
    }
};
</script>
