<template>
    <span class="uk-inline uk-position-center-right" style="right: 30px">
        <a
            :key="`bell-${logger.muted}`"
            uk-icon="ye-logs"
            :title="$t('Essential Logs')"
            uk-tooltip="delay: 500"
            ratio="0.8"
            class="uk-icon-link"
            :class="{
                'uk-text-danger': logger.hasErrors,
                'uk-text-warning': logger.hasWarnings
            }"
            @click.prevent="openConsole"
        ></a>
        <span
            v-if="logger.hasAnyLog"
            class="uk-text-meta uk-position-top-right ye-sidebar-logs-total"
            :class="{
                'uk-text-danger': logger.hasErrors,
                'uk-text-warning': logger.hasWarnings
            }"
            v-text="logger.total"
        ></span>
    </span>
</template>

<script>
import api from '@yootheme/api';
import essentials from 'yooessentials';
import LogsModal from './LogsModal.vue';

export default {
    name: 'YooessentialsSidebarConsole',

    computed: {
        logger() {
            return essentials.helpers.Logger;
        },
        infos() {
            return this.logger.infos || {};
        },
        errors() {
            return this.logger.errors || {};
        },
        warnings() {
            return this.logger.warnings || {};
        }
    },

    // events: {
    //     readyPreview: {
    //         handler() {
    //             if (this.logger.hasErrors && !this.logger.muted) {
    //                 this.openConsole();
    //             }
    //         },

    //         priority: -95
    //     }
    // },

    methods: {
        openConsole() {
            api.uikit.openModal(LogsModal);
        }
    }
};
</script>
