/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import hooks from '@yootheme/hooks';
import essentials from 'yooessentials';
import { LayoutsModel } from './models';
import { LibrariesSection } from './components';

import './extend';

Vue.component('yooessentials-layout-libraries', LibrariesSection);

hooks.after('app.init', () => {
    essentials.helpers.Layouts = new Vue(LayoutsModel);
});
