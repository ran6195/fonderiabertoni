/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { includes } from 'uikit-util';
import essentials from 'yooessentials';
import SchemaHelper from '../SchemaHelper';

export const pageOption = {
    priority: 20,
    name: 'page',
    title: 'Page',
    match: (source) => getPageSources().find(({ name }) => name === source.query),
    matchNode: () => getPageSources().length,
    queries: () => getPageSources()
};

function getPageSources() {
    const view = essentials.yoo.Builder?.view;
    const fields = SchemaHelper.rootQueryFields;

    if (!fields) {
        return [];
    }

    return fields?.filter(
        ({ metadata }) => metadata?.group === 'Page' && includes(metadata?.view ?? [], view)
    );
}
