/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import { isEmpty } from 'uikit-util';
import { FieldsPanel } from '@yootheme/sidebar';
import Source from '../Source';

export default {
    name: 'YooessentialsSourceQueryFieldArgs',

    inject: {
        $source: {
            default: null
        }
    },

    props: {
        field: Object,
        values: Object
    },

    render(h) {
        const { node } = this.$parent;
        const source = new Source(this.$source ?? node.source, node);
        const fields = source.queryFieldSchema?.metadata?.arguments;

        // commented this out, overriding inherited args is supported
        // if (source.isInheriting) {
        //     return null;
        // }

        if (isEmpty(fields)) {
            return null;
        }

        // a hint for the picker
        source.isNodeSource = true;

        return h(
            FieldsPanel,
            {
                source,
                props: {
                    panel: {
                        name: 'yooessentials-source-query-field-args',
                        fields
                    },
                    values: source.queryFieldArguments
                },
                //update to onChange in vue 3
                on: {
                    change(value, { name }) {
                        source.setQueryFieldArgument(name, value);
                    }
                },
                key: `args-${source.query}-${source.queryField}`
            },
            []
        );
    }
};
