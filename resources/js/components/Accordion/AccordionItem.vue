<template>
    <div class="cursor-pointer relative">
        <div
            class="flex justify-between items-center"
            :class="triggerClasses"
            @click="open">
            <slot name="accordion-trigger"></slot>
            <chevron-right :width="30" :height="30" :svgClass="{ 'transition transform duration-100 ease-in-out rotate-90' : visible }" />
        </div>

        <transition
            name="accordion"
            @enter="start"
            @after-enter="end"
            @before-leave="start"
            @after-leave="end">
            <div class="accordion__content" :class="contentClasses" v-show="visible">
                <slot name="accordion-content"></slot>
            </div>
        </transition>
  </div>
</template>


<script>
import ChevronRight from '../Svg/ChevronRight.vue'

export default {
    props: {
        triggerClass: {
            type: String,
            default: 'something',
        },
        contentClass: {
            type: String,
            default: 'something',
        },
    },
    inject: ["Accordion"],
    data: () => ({
        index: null,
    }),
    components: {
        ChevronRight
    },
    computed: {
        visible() {
            return this.index == this.Accordion.active
        },
        triggerClasses() {
            return [
                { accordion__trigger_active: this.visible, },
                this.triggerClass,
                // this.contentClass,
            ];
        },
        contentClasses()
        {
            return [
                this.contentClass,
            ];
        }
    },
    methods: {
        open() {
            if (this.visible) {
                this.Accordion.active = null;
            } else {
                this.Accordion.active = this.index;
            }
        },
        start(el) {
            el.style.height = el.scrollHeight + "px";
        },
        end(el) {
            el.style.height = "";
        },
    },
    created() {
        this.index = this.Accordion.count++;
    },
}
</script>

<style lang="scss" scoped>

.accordion-enter-active,
.accordion-leave-active {
  will-change: height, opacity;
  transition: height 0.3s ease, opacity 0.3s ease;
  overflow: hidden;
}

.accordion-enter,
.accordion-leave-to {
  height: 0 !important;
  opacity: 0;
}
</style>
