<template>
    <div class="specs">
        <div class="label capitalize-first">
            {{ label }}
        </div>
        <div class="value">
            {{ value }}
        </div>
    </div>
</template>

<script>

export default {
    props: {
        label: {
            type: String,
            default: null,
        },
        value: {
            type: [String,Number],
            default: null,
        }
    }
}
</script>

<style>
    .capitalize-first::first-letter {
        text-transform: uppercase;
    }
</style>

<style lang='scss' scoped>
  .specs {
    @apply grid grid-cols-2 mb-3
  }
  .label {
    @apply text-gray-300 text-xs font-bold
  }
  .value {
    @apply text-xs text-blue-light font-bold pl-2
  }
</style>
