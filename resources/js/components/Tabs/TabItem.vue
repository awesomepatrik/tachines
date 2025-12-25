<template>
    <a @click.prevent="select" :class="[{'active': active }, {'inactive': !active }]"
    class="tab-item cursor-pointer">
        <slot v-bind:active="active" />
    </a>

</template>

<script>

export default {
    inject: ['Tabs', 'Contents'],
    props:{
        isInitialLoad:{
            type: Boolean,
            default: true
        },
        disableClick:{
            type:Boolean,
            default:false
        }
    },
    data(){
        return{
            index: null,
            initialLoad: this.isInitialLoad,
            clickDisable: this.disableClick
        }
    },
    methods: {
        select() {
            if(!this.clickDisable){
                this.Tabs.active = this.index
                this.Contents.active = this.index
                this.initialLoad = false;
                this.$emit('selectedCategory');
            }

        }
    },
    created() {
        this.index = this.Tabs.count++
    },
    computed: {
        active() {
            if(!this.initialLoad){
                return this.Tabs.active === this.index
            }else{
                return false;
            }

        }
    },
    watch :{
        isInitialLoad : function(newVal, oldVal){
            this.initialLoad = newVal;
        }
    }

}
</script>

<style lang='scss' scoped>
    .tab-item {
        @apply transition duration-200 ease-in-out md:w-full relative p-2 md:px-5 md:pt-[3.4rem] md:pb-[0.7rem] flex flex-col items-center justify-center
    }
    .tab-item svg, .tab-item > div > span:nth-child(1), .tab-item svg + span {
      @apply duration-300 ease-in
    }
    .tab-item > div > span:nth-child(1) {
      @apply md:p-3 p-1 #{!important}
    }
    .tab-item svg {
      @apply md:h-[3.8rem] h-8 md:w-[85%]
    }
    .tab-item svg + span {
      @apply break-all
    }
    .tab-item.active {
        @apply bg-white
    }
    .tab-item.inactive {
      @apply bg-[#f2f2f2]
    }
    .tab-item.inactive svg + span {
      @apply text-[#c4c4c4]
    }
    .tab-item.inactive:hover svg + span {
      @apply text-[#8e8f90]
    }
    .tab-item.inactive svg {
      fill-opacity: 0.4;
    }
    .tab-item.inactive:hover svg {
      fill-opacity: 0.7
    }
    .tab-item.inactive > div > span:nth-child(1) {
      @apply text-[#c4c4c4]
    }
    .tab-item.inactive:hover > div > span:nth-child(1) {
      @apply text-[#8e8f90]
    }
</style>
