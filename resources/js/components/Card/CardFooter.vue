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
      default: 'flex justify-between lg:justify-end items-center',
    },
    extraCss: {
      type: String,
      default: '',
    }
  },
  computed: {
    computedClasses() {
      return this.defaultCss + ' ' + this.extraCss
    }
  }
}
</script>
