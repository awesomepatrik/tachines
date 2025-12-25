<template>
    <div @click.prevent="handleClick" class="card-thumb-ratio" :style="'background-image:url('+src+');'+addStyles">
        <!-- <img :src="src" /> -->
        <slot/>
    </div>
</template>

<script>
    export default {
        props: {
            src: {
                type: String,
                default: null
            },
            w: {
                type: Number,
            },
            h: {
                type: Number,
            },
        },
        computed: {
            addStyles () {
                return '--tw-aspect-w: '+this.w+'; --tw-aspect-h: '+this.h+';'
            }
        },
        methods: {
            handleClick () {
                this.$emit('click')
            }
        }
    }
</script>

<style lang="scss" scoped>
.card-thumb-ratio {
    @apply aspect-w-1 aspect-h-1;
    position: relative;
    // padding-bottom: calc(239 / 358 * 100%);
    @apply bg-cover bg-center
}
</style>