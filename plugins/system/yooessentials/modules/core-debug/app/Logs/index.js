/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import UIkit from 'uikit';
import { wrapAll, append, $ } from 'uikit-util';
import hooks from '@yootheme/hooks';
import essentials from 'yooessentials';
import LoggerModel from './LoggerModel.js';
import SidebarConsole from './SidebarConsole.vue';

hooks.before('app.init', ({ extend }) => {
    essentials.helpers.Logger = new Vue(LoggerModel);

    extend({
        mounted() {
            initConsole();
        }
    });
});

function initConsole() {
    const sidebar = $('.yo-sidebar');
    const wrapper = $('<div class="uk-flex uk-flex-right"></div>');
    wrapAll($('.yo-sidebar-footer .uk-position-center-right', sidebar), wrapper);
    const consoleBar = new Vue({ extends: SidebarConsole }).$mount();

    append(wrapper, consoleBar.$el);
}

UIkit.icon.add(
    'ye-logs',
    `<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
        <path fill="none" stroke="currentColor" stroke-width="1.1" d="M17,15.5 L3,15.5 C2.99,14.61 3.79,13.34 4.1,12.51 C4.58,11.3 4.72,10.35 5.19,7.01 C5.54,4.53 5.89,3.2 7.28,2.16 C8.13,1.56 9.37,1.5 9.81,1.5 L9.96,1.5 C9.96,1.5 11.62,1.41 12.67,2.17 C14.08,3.2 14.42,4.54 14.77,7.02 C15.26,10.35 15.4,11.31 15.87,12.52 C16.2,13.34 17.01,14.61 17,15.5 L17,15.5 Z"></path>
        <path fill="none" stroke="currentColor" d="M12.39,16 C12.39,17.37 11.35,18.43 9.91,18.43 C8.48,18.43 7.42,17.37 7.42,16"></path>
    </svg>`
);

// UIkit.icon.add(
//     'ye-logs-muted',
//     `<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
//         <path fill="none" stroke="currentColor" stroke-width="1.1" d="M17,15.5 L3,15.5 C2.99,14.61 3.79,13.34 4.1,12.51 C4.58,11.3 4.72,10.35 5.19,7.01 C5.54,4.53 5.89,3.2 7.28,2.16 C8.13,1.56 9.37,1.5 9.81,1.5 L9.96,1.5 C9.96,1.5 11.62,1.41 12.67,2.17 C14.08,3.2 14.42,4.54 14.77,7.02 C15.26,10.35 15.4,11.31 15.87,12.52 C16.2,13.34 17.01,14.61 17,15.5 L17,15.5 Z"/>
//         <path fill="none" stroke="currentColor" d="M12.39,16 C12.39,17.37 11.35,18.43 9.91,18.43 C8.48,18.43 7.42,17.37 7.42,16"/>
//         <line x1="2" y1="2" x2="18" y2="18" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/>
//     </svg>`
// );
