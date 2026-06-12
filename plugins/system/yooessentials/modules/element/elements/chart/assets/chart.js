/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import UIkit from 'uikit';
import Chart from 'chart.js/auto';
import Deferred from 'chartjs-plugin-deferred';
import { addClass, append, attr, css, isUndefined } from 'uikit-util';

UIkit.component('yooessentials-chart', {
    args: 'config',

    beforeConnect() {
        this.config = JSON.parse(atob(this.config));
        attr(this.$el, 'uk-yooessentials-chart', '');
    },

    connected() {
        addClass(this.$el, 'uk-position-relative');
        css(this.$el, { width: this.width, height: this.height });

        const canvas = append(this.$el, '<canvas/>');

        if (this.config?.options?.plugins?.deferred) {
            this.config.plugins = [Deferred];
        }

        this.processTooltipCallback('title');
        this.processTooltipCallback('label');
        this.processTooltipCallback('footer');
        this.processTicksCallback('y');
        this.processTicksCallback('x');

        this.$chart = new Chart(canvas, this.config);
    },

    props: {
        config: String,
        width: String,
        height: String
    },

    data: function () {
        return {
            config: {}
        };
    },

    methods: {
        processTooltipCallback(type) {
            const callback = this.config?.options?.plugins?.tooltip?.callbacks?.[type];

            if (isUndefined(callback) || !callback) {
                return;
            }

            const debug = this.config.debug;
            const cb = new Function('items', 'item', `return ${callback}`);

            this.config.options.plugins.tooltip.callbacks[type] = function (items) {
                try {
                    const item = items[0] || items;
                    item.metadata = item.dataset?.metadata?.[item.dataIndex];

                    return cb.call(this, items, item);
                } catch (e) {
                    if (debug) {
                        console.error(e);
                    }
                    return 'Error';
                }
            };
        },

        processTicksCallback(scale) {
            const callback = this.config?.options?.scales?.[scale]?.ticks?.callback;

            if (isUndefined(callback)) {
                return;
            }

            if (!callback) {
                delete this.config.options.scales[scale].ticks.callback;
                return;
            }

            const debug = this.config.debug;
            const cb = new Function('label', 'value', 'index', 'ticks', `return ${callback}`);

            this.config.options.scales[scale].ticks.callback = function (value, index, ticks) {
                try {
                    return cb.call(this, this.getLabelForValue(value), value, index, ticks);
                } catch (e) {
                    if (debug) {
                        console.error(e);
                    }
                    return 'Error';
                }
            };
        }
    }
});
