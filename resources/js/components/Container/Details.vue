<template>
    <div :class="computedClasses">
        <slot/>
    </div>
</template>

<script>
    export default {
        name: 'details-container',
        props: {
            extraCss: {
                type: String,
                default: '',
            }
        },
        computed: {
            computedClasses() {
                return ['details', this.extraCss]
            }
        }
    }
</script>

<style scoped lang='scss'>
    .details {
        @apply bg-white mb-4 lg:px-[7rem] lg:py-[3.7rem] md:px-[1.8rem] md:py-[1rem] sm:px-3 sm:py-3 xs:px-3 xs:py-3 xxs:px-3 xxs:py-3
        }
</style>
