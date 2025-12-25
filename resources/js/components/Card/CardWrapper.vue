<template>
    <div class="card-wrapper default-ad-card card-cls" :class="extraCss">
        <slot />
    </div>
</template>

<script>

export default {
    props: {
        extraCss: {
            type: String,
        }
    },
    computed: {
        extraClasses() {
            return this.extraCss + ' ' + (this.extraCss != 'border-black' ? 'border-white' : '')
        },
    }
}
</script>

<style scoped lang="scss">
.card-wrapper {
  @apply p-3 bg-white pb-3 flex flex-col justify-between
}
.default-ad-card {
  @apply border-white border #{!important}
}
</style>
