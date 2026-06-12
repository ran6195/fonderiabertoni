/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

export default function () {
    return {
        name: 'SourceFieldArgsOverride',
        inject: ['Builder'],
        props: {
            field: Object,
            values: Object
        },
        render() {
            // support for prop source
            this.node = this.values?.query ? { source: this.values } : this.$parent.node;

            return;
        }
    };
}
