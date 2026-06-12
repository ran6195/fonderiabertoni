<template>
    <div>
        <div v-if="name" class="uk-margin uk-text-bold uk-text-truncate" v-html="name"></div>

        <div v-if="log.path" class="uk-margin-bottom" v-html="log.path"></div>

        <div v-if="log.trace" class="uk-overflow-auto uk-margin-bottom">
            <pre style="background-color: white" class="uk-height-small"><code
                tabindex="0"
                @keydown="handleCodeSelection"
            >{{ log.trace | json }}</code></pre>
        </div>

        <div v-if="misc" class="uk-overflow-auto">
            <pre style="background-color: white" class="uk-height-small"><code
                tabindex="0"
                @keydown="handleCodeSelection"
                v-html="misc"
            ></code></pre>

            <!-- <div v-if="misc" class="uk-overflow-auto">
                <dl class="uk-description-list">
                    <template v-for="(value, key) in misc">
                        <dt :key="`dt-${key}`">{{ key }}</dt>
                        <dd :key="`dd-${key}`">{{ value }}</dd>
                    </template>
                </dl>
            </div> -->
        </div>
    </div>
</template>

<script>
export default {
    title: 'YooessentialsLogsModalLog',

    filters: {
        json(value) {
            if (!value) return '';

            if (typeof value === 'string') {
                try {
                    value = JSON.parse(value);
                } catch (e) {
                    return value;
                }
            }

            return JSON.stringify(value, null, 2);
        }
    },

    props: {
        log: Object
    },

    computed: {
        name() {
            return this.log.name ?? this.log.error ?? this.log.log ?? '';
        },
        misc() {
            // eslint-disable-next-line no-unused-vars
            const { trace, path, exception, ...misc } = this.log || {};

            if (Object.keys(misc).length === 0) return null;

            return JSON.stringify(misc, null, 2);
        }
    },

    methods: {
        handleCodeSelection(e) {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'a') {
                e.preventDefault();

                const el = e.target;

                if (el && window.getSelection && document.createRange) {
                    const range = document.createRange();
                    range.selectNodeContents(el);
                    const sel = window.getSelection();
                    sel.removeAllRanges();
                    sel.addRange(range);
                }
            }
        }
    }
};
</script>
