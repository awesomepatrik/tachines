<template>
    <div class="tab-menu">
        <slot />
    </div>
</template>

<style lang="scss" scoped>
    .tab-menu {
        @apply md:flex md:flex-row md:items-stretch md:justify-evenly md:flex-nowrap grid grid-cols-3
    }
</style>
