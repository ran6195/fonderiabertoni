/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import Vue from 'vue';
import api from '@yootheme/api';
import http from '@yootheme/http';
import hooks from '@yootheme/hooks';
import essentials from 'yooessentials';
import { deepCopy } from '@yooessentials/util';
import { findSidebarClosestPanel, getClosestFormArea, getFormFields } from './helper';

let initialSchema;
let currentFormAreaNode;

const query = { name: 'yooessentials_form_query' };

const FormOption = {
    priority: 90,
    name: 'yooessentials.form',
    group: 'primary',
    title: 'Submission',
    description: 'Form submission source',
    query: () => query,
    queries: () => {
        if (!currentFormAreaNode) {
            return [];
        }

        return [
            {
                name: query.name,
                metadata: {
                    option: 'yooessentials.form',
                    label: Vue.i18n.t('Form'),
                    group: Vue.i18n.t('Submission'),
                    description: Vue.i18n.t('Form submission source')
                },
                type: {
                    name: 'YooessentialsForm'
                }
            }
        ];
    },
    match: ({ prop }) => prop?.query?.name === query.name,
    matchNode: () =>
        Boolean(currentFormAreaNode && findSidebarClosestPanel((panel) => panel.yeAction)),
    resolve: ({ prop }) => {
        prop.query = { ...(prop.query || {}), ...query };
    }
};

hooks.after('app.init', () => {
    essentials.helpers.Dynamic?.options?.push(FormOption);
});

Vue.events.on('yooessentialsSourceQueryOrigin', ({ result }, { node, prop }) => {
    if (result) {
        return result;
    }

    prop = essentials.helpers.Source.getProp(node, prop);

    if (prop?.query?.name === 'yooessentials_form_query') {
        return 'yooessentials.form';
    }
});

Vue.events.on('transformedNode', (e, newNode, node) => {
    if (
        node.children &&
        node.type.startsWith('yooessentials_form_') &&
        newNode.type.startsWith('yooessentials_form_') &&
        node.children.every((n) => n.type === 'yooessentials_form_option')
    ) {
        newNode.children = node.children;
    }
});

Vue.events.on('editNode', (e, node) => {
    if (node.type !== 'yooessentials_form' || !api.builder?.schema) {
        return;
    }

    initialSchema = deepCopy(api.builder.schema);
    currentFormAreaNode = node;

    refreshFormSchema(node);
});

Vue.events.on('closePanel', (e, payload, panel) => {
    const closestFormArea = getClosestFormArea(panel.props?.node);

    if (closestFormArea) {
        refreshFormSchema(currentFormAreaNode);
    } else if (initialSchema) {
        api.builder.schema = initialSchema;

        initialSchema = null;
        currentFormAreaNode = null;
    }
});

// remove Dynamic Options not available during a form submissions (limited to actions)
Vue.events.on(
    'essentialsDynamicOptionMatchNode',
    ({ result }, options) => {
        result = result || options;

        if (currentFormAreaNode && findSidebarClosestPanel((p) => p.yeAction)) {
            return result.filter((opt) => !['node', 'parent', 'page'].includes(opt.name));
        }

        return result;
    },
    -100
);

export function refreshFormSchema(node) {
    const controls = getFormFields(node, essentials.yoo.Builder).filter(
        (n) => n.props?.control_name
    );

    controls.length &&
        http('yooessentials/form/schema')
            .post({ controls })
            .json((schema) => {
                api.builder.schema = schema;
            });
}
