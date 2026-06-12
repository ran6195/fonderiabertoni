<template>
    <div>
        <Switcher :tabs="tabs" storage="ye.builder.logs.tab">
            <template #header-right>
                <a
                    :key="`bell-${logger.muted}`"
                    :uk-icon="logger.muted ? 'bell' : 'bell-muted'"
                    :title="$t('Toggle Notifications')"
                    uk-tooltip="delay: 500"
                    class="uk-icon-link"
                    @click.prevent="logger.toggleNotifications"
                ></a>
            </template>

            <template v-if="!logger.hasAnyLog" #logs>
                <div class="uk-padding uk-text-center uk-text-muted">
                    <span uk-icon="icon: info; ratio: 2"></span>
                    <div class="uk-margin-small-top">
                        {{ $t('No logs at the moment.') }}
                    </div>
                </div>
            </template>

            <template v-else #logs>
                <div v-if="logger.hasAnyLog" key="logs" class="uk-modal-body">
                    <div v-for="(log, i) in infos" :key="i">
                        <ModalLog :log="log" />
                        <hr v-if="infos.length && log !== infos.at(-1)" />
                    </div>
                </div>
            </template>

            <template #errors>
                <div key="errors" class="uk-modal-body">
                    <div v-for="(log, i) in errors" :key="i">
                        <ModalLog :log="log" />
                        <hr v-if="errors.length && log !== errors.at(-1)" />
                    </div>
                </div>
            </template>

            <template #warnings>
                <div key="warnings" class="uk-modal-body">
                    <div v-for="(log, i) in warnings" :key="i">
                        <ModalLog :log="log" />
                        <hr v-if="warnings.length && log !== warnings.at(-1)" />
                    </div>
                </div>
            </template>
        </Switcher>

        <div class="uk-modal-footer uk-flex uk-flex-between uk-flex-middle">
            <span class="uk-text-meta">
                {{
                    $t(
                        'Logs are visible because you are logged in as an administrator or debug mode is enabled.'
                    )
                }}
            </span>
            <button class="uk-button uk-button-primary uk-margin-xlarge-left uk-modal-close">
                {{ $t('Close') }}
            </button>
        </div>
    </div>
</template>

<script>
import essentials from 'yooessentials';
import { Switcher } from '@yooessentials/components';
import ModalLog from './LogsModalLog.vue';

export default {
    title: 'YooessentialsLogsModal',

    components: {
        Switcher,
        ModalLog
    },

    computed: {
        logger() {
            return essentials.helpers.Logger;
        },
        infos() {
            return this.logger.logs.infos ?? [];
        },
        errors() {
            return this.logger.logs.errors ?? [];
        },
        warnings() {
            return this.logger.logs.warnings ?? [];
        },
        tabs() {
            if (!this.logger.hasAnyLog) {
                return ['logs'];
            }

            const tabs = ['infos', 'errors', 'warnings'].filter(
                (key) => this.logger.logs[key]?.length
            );

            return tabs.map((tab) => (tab === 'infos' ? 'logs' : tab));
        }
    }
};
</script>
