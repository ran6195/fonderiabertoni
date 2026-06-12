<script>
import AsyncField from './AsyncField.vue';

export default {
    name: 'AsyncFields',

    extends: AsyncField,

    methods: {
        fetch() {
            this.doFetch().then((fields) => {
                this.fields = fields;
            });
        }
    }
};
</script>
