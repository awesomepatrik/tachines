<template>
  <img
    :src="src"
    :width="width" 
    :height="height"
    class="mx-auto p-2.5"
    viewBox="0 0 92 60"
    fill="none"
  />
</template>

<script>
export default {
  props: {
    width: {
      type: Number,
      default: 102,
    },
    height: {
      type: Number,
      default: 90,
    },
    src: {
      type: String,
      default: "",
    },
    active: {
      type: Boolean,
      default: true,
    },
  },
  computed: {
    primaryColor() {
      return this.active ? "#043ED6" : "#D1D5DA";
    },
    secondaryColor() {
      return this.active ? "#6CC1FF" : "#9CA3AF";
    },
  },
};
</script>
