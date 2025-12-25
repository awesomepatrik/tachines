<template>
    <div v-show="selected" class="transition duration-200 ease-in-out block w-full bg-white relative p-3">
        <slot />
    </div>
</template>

<script>
export default {
    inject: ['Contents'],
    mounted() {
    },
    data: () => ({
        index: null,
    }),
    computed: {
        selected() {
            return this.Contents.active === this.index
        }
    },
    created() {
        this.index = this.Contents.count++
    }
}
</script>
