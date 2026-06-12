/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import hooks from '@yootheme/hooks';
import BaseFields from '@yootheme/fields';
import essentials from 'yooessentials';
import { StorageModel } from './models';
import { StoragesSection } from './components';
import * as fields from './fields';

Vue.component('yooessentials-storages', StoragesSection);

Object.assign(BaseFields.components, fields);

hooks.after('app.init', () => {
    essentials.helpers.Storage = new Vue(StorageModel);
});
