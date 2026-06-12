/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import hooks from '@yootheme/hooks';
import BaseFields from '@yootheme/fields';
import essentials from 'yooessentials';
import { uuid } from '@yooessentials/util';
import * as fields from './fields';

import './status';
import './dynamic';
import './placeholder';
import * as FormHelper from './helper';

Object.assign(BaseFields.components, fields);

hooks.before('app.init', ({ extend }) => {
    essentials.helpers.Form = FormHelper;

    extend({
        events: {
            saveElement(e, node) {
                const formNodes = FormHelper.getFormAreas(node);

                // keep the form abstracted when saved to a library
                formNodes.forEach((form) => {
                    delete form.formid;
                });
            },

            loadPreview() {
                const formNodes = FormHelper.getFormAreas(essentials.yoo?.Builder?.node);

                const formIds = formNodes.map((form) => form.formid);
                const hasDuplicates = formIds.some((id, i) => !id || formIds.indexOf(id) !== i);

                // if any duplicate formid detected, reassign all form nodes
                if (hasDuplicates) {
                    formNodes.forEach((form) => {
                        form.formid = uuid(8);
                    });
                }

                // assign ids to form nodes without formid
                formNodes.forEach((form) => {
                    if (!form.formid) {
                        form.formid = uuid(8);
                    }
                });
            }
        }
    });
});
