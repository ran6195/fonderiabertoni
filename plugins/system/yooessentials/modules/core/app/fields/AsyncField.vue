<template>
    <input v-if="attributes.disabled" disabled class="uk-input" />

    <div v-else-if="error" class="uk-text-danger">{{ error }}</div>

    <div v-else-if="fetching || !fields">{{ $t('Fetching') }} ...</div>

    <div v-else :class="Object.keys(fields).length > 1 ? 'ye-async-fields' : 'ye-async-field'">
        <BuilderPanel
            v-if="Builder"
            :builder="Builder"
            :node="$node"
            :panel="{ fields }"
            :values="values"
        />

        <fields-panel v-else :panel="{ fields }" :values="values" />
    </div>
</template>

<script>
import http from '@yootheme/http';
import fields from '@yootheme/fields';
import { BuilderPanel } from '../components';
import { deepCopy } from '../util';

const cache = new Map();

export default {
    name: 'AsyncField',

    components: {
        BuilderPanel
    },

    extends: fields.components.FieldText,

    inject: {
        Builder: { default: undefined },
        $node: { default: undefined }
    },

    data: () => ({
        error: '',
        fetching: false,
        fields: null
    }),

    created() {
        if (!this.field.endpoint) {
            throw new Error('AsyncFields: Missing endpoint');
        }

        this.$watch(
            'attributes.disabled',
            (disabled) => {
                if (!disabled) {
                    this.fetch();
                }
            },
            { immediate: true }
        );
    },

    methods: {
        fetch() {
            this.doFetch().then((result) => {
                const field = deepCopy({ ...this.field, ...result });

                // Remove unwanted properties
                delete field.component;
                delete field.description;
                delete field.name;
                delete field.label;
                delete field.show;
                delete field.source;
                delete field.buttons;

                this.fields = { [this.field.name]: field };
            });
        },

        doFetch(params = {}) {
            params = { ...params, ...(this.field.params || {}) };
            this.$trigger('yooessentials-resolve-field-argument', params);

            const cacheKey = JSON.stringify({ endpoint: this.field.endpoint, params });

            if (cache.has(cacheKey)) {
                this.fetching = false;
                return Promise.resolve(cache.get(cacheKey));
            }

            this.error = false;
            this.fetching = true;

            return http(this.field.endpoint)
                .post(params)
                .json((fields) => {
                    this.fetching = false;
                    cache.set(cacheKey, fields);
                    return fields;
                })
                .catch((e) => {
                    this.error = e?.json || e?.message || e?.toString() || 'Error';
                    this.fetching = false;
                });
        }
    }
};
</script>
