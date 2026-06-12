<script>
import api from '@yootheme/api';
import http from '@yootheme/http';
import { debounce, keyBy } from '../util';
import { DropdownList } from '../components';
import InputDropField from './InputDrop.vue';
import { isArray, isString } from 'uikit-util';

const cache = new Map();

export default {
    name: 'InputDropAsync',

    extends: InputDropField,

    inject: ['Fields'],

    data: () => ({
        loading: false,
        lastFetched: null
    }),

    computed: {
        // required fields, triggers loading
        watching() {
            return this.field.watch?.split(',') || [];
        },
        // not required, triggers loading
        observing() {
            return this.field.observe?.split(',') || [];
        },
        selectedText() {
            const entries = keyBy(this.entries, 'value');
            const text = entries?.[this.selected]?.text || this.metadata.name || this.selected;

            if (this.loading) {
                return `${text} ...`;
            }

            return text;
        },
        metadata: {
            get() {
                return this.values._meta?.fields?.[this.field.name] || {};
            },

            set() {
                // if (this.field.meta !== true) {
                //     return;
                // }
                // const meta = this.values._meta || {};
                // set(meta, `fields.${this.field.name}`, val);
                // // this.$set(this.values, '_meta', meta);
            }
        }
    },

    watch: {
        selected() {
            if (this.selectedText) {
                this.metadata = { name: this.selectedText };
            }
        },

        entries() {
            if (this.selectedText) {
                this.metadata = { name: this.selectedText };
            }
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

        if (this.watch) {
            return;
        }

        if (this.field.autoSelect && !this.selected) {
            this.fetch().then(() => {
                if (this.entries.length === 1) {
                    this.selected = this.entries[0].value;
                }
            });
        } else {
            // this.fetch();
        }
    },

    methods: {
        async open() {
            if (this.loading) {
                return;
            }

            this.watching.forEach((watch) => {
                const watchedValue = this.values[watch];

                if (!watchedValue) {
                    const fieldslit = this.flattenFields(this.Fields.fieldset);
                    const label = fieldslit[watch]?.label || watch;

                    this.error = `${label} must be specified`;
                    return;
                }
            });

            await this.fetch();

            if (this.error) {
                return;
            }

            const value = await api.uikit.promptDropdown(
                {
                    functional: true,
                    render: (h, { listeners }) =>
                        h(DropdownList, {
                            props: {
                                async: true,
                                entries: this.entries,
                                selected: this.selected,
                                loading: this.loading,
                                maxHeight: this.field.dropsize
                            },
                            on: {
                                search: debounce((val) => {
                                    this.fetch({ query: val }, true);
                                }, 300),
                                resolve: (item) => {
                                    this.value = item;
                                    listeners.resolve(item);
                                }
                            }
                        })
                },
                {},
                this.$el,
                { classes: 'yo-dropdown', flip: false }
            );

            if (value) {
                this.selected = value;
            }
        },

        fetch(params = {}, force = false) {
            const msSinceLastFetch = Date.now() - this.lastFetched;

            if (!force && msSinceLastFetch < 20000) {
                return;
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
            this.loading = true;

            return http(this.field.endpoint)
                .post(params)
                .json()
                .then((options) => {
                    if (isArray(options)) {
                        this.entries = this.flattenOptions(options);
                        this.lastFetched = Date.now();

                        if (this.entries.length) {
                            cache.set(cacheKey, this.entries);
                        }
                    } else {
                        this.error = isString(options) ? options : 'Invalid Options';
                        this.entries = [];
                        cache.delete(cacheKey);
                    }

                    this.loading = false;
                    return options;
                })
                .catch((e) => {
                    if (e instanceof SyntaxError) {
                        this.error = e;
                    } else if (e.status === 404) {
                        this.error = 'Endpoint not found: ' + e?.response?.url;
                    } else if (e.status === 400) {
                        this.error = e.message || e.text;
                    }

                    this.entries = [];
                    cache.delete(cacheKey);
                    this.loading = false;
                });
        },

        flattenOptions(options = [], group = '') {
            return options.reduce((carry, option) => {
                return [
                    ...carry,
                    ...(option.group
                        ? this.flattenOptions(option.group, option.text)
                        : [{ ...option, group }])
                ];
            }, []);
        },

        flattenFields(obj, result = {}) {
            const fields = obj.fields;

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
