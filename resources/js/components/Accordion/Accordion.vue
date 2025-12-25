<template>
    <div class="accordion">
        <slot></slot>
    </div>
</template>

<script>
export default {
    props: {},
    data: () => ({ 
        Accordion: {
            count: 0,
            active: null
        }
        
    }),
    provide() {
        return { Accordion: this.Accordion };
    },
}
</script>

<style lang="scss" scoped>
.accordion {
  list-style: none;
  margin: 0;
  padding: 0;

  &__item:last-child {
    border-bottom: none;
  }
}
</style>
