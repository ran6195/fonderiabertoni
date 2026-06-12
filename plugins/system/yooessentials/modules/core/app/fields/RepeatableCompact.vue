<template>
    <div>
        <ul class="uk-list ye-repeatable-compact">
            <li
                v-for="(v, i) in value"
                :key="i"
                class="uk-visible-toggle uk-position-relative uk-margin-small-top"
                tabindex="-1"
            >
                <component
                    :is="repeatedFieldComponent"
                    :values="{ [i]: v }"
                    :field="{ ...repeatableField, name: [i] }"
                    @change="(v) => set(i, v)"
                />

                <a
                    href=""
                    uk-tooltip="delay: 1000; pos: left"
                    class="ye-repeatable-compact-delete yo-builder-icon-delete uk-invisible-hover"
                    :title="$t('Remove item')"
                    @click.prevent="remove(i)"
                ></a>
            </li>
        </ul>

        <button
            class="uk-button uk-button-default uk-button-small"
            type="button"
            @click.prevent="add"
        >
            {{ $t(field.txtAdd || 'Add') }}
        </button>
    </div>
</template>

<script>
import Repeatable from './Repeatable.vue';
import { isEmpty } from 'uikit-util';

export default {
    name: 'RepeatableCompactField',

    extends: Repeatable,

    methods: {
        isEmpty
    }
};
</script>
