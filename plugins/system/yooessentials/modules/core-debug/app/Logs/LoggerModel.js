/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { storage } from '@yooessentials/util';
import essentials from 'yooessentials';

const storageKey = 'yooessentials.logs.notifications';

if (storage[storageKey] === undefined) {
    storage[storageKey] = 'off';
}

export default {
    data: () => ({
        notifications: storage[storageKey],
        logs: essentials.logs || {
            infos: [],
            errors: [],
            warnings: []
        }
    }),

    computed: {
        infos: {
            get() {
                return this.logs.infos || [];
            },
            set(values) {
                this.logs.infos = values;
            }
        },
        errors: {
            get() {
                return this.logs.errors || [];
            },
            set(values) {
                this.logs.errors = values;
            }
        },
        warnings: {
            get() {
                return this.logs.warnings || [];
            },
            set(values) {
                this.logs.warnings = values;
            }
        },
        muted() {
            return this.notifications === 'off';
        },
        total() {
            return this.infos.length + this.errors.length + this.warnings.length;
        },
        hasInfos() {
            return this.logs?.infos?.length > 0;
        },
        hasErrors() {
            return this.logs?.errors?.length > 0;
        },
        hasWarnings() {
            return this.logs?.warnings?.length > 0;
        },
        hasAnyLog() {
            return this.hasInfos || this.hasWarnings || this.hasErrors;
        }
    },

    methods: {
        addInfos(infos) {
            this.logs.infos.push(...infos);
        },
        addErrors(errors) {
            this.logs.errors.push(...errors);
        },
        addWarnings(warnings) {
            this.logs.warnings.push(...warnings);
        },
        toggleNotifications() {
            this.notifications = storage[storageKey] = this.notifications === 'on' ? 'off' : 'on';
        }
    },

    events: {
        readyPreview: {
                handler(e, { window: { $yooessentials = {} }, document }) {
                    document.addEventListener('yooessentials-form:submitted', (formEvent) => {
                        formEvent.detail.forEach(({ response }) => {
                            if (response.ignored_errors?.length <= 0) {
                                return;
                            }
                            this.addErrors(response.ignored_errors);
                        })
                    });

                this.addInfos($yooessentials.infos || []);
                this.addErrors($yooessentials.errors || []);
                this.addWarnings($yooessentials.warnings || []);
            },

            priority: -90
        }
    }
};
