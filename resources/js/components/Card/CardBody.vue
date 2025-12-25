<template>
    <div :class="computedClasses">
        <slot />
    </div>
</template>
<script>

    export default {
        props: {
            defaultCss: {
                type: String,
                default: 'mt-2 mb-3 border-white'
            },
            extraCss: {
                type: String,
                default: ''
            }
        },
        computed: {
            computedClasses() {
                return this.extraCss + ' ' + this.defaultCss
            },
        }
    }
</script>
