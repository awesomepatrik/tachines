<template>
    <div class="tab w-full">
        <slot />
    </div>
</template>

<script>
export default {
    props:{
        defaultIndex:{
            type: Number,
            default:0
        }
    },
    data(){
        return{
            Contents: {
                count: 0,
                active: this.defaultIndex,
            },
            Tabs: {
                count: 0,
                active: this.defaultIndex,
            }
        }
    },
    provide() {
        return {
            Contents: this.Contents,
            Tabs: this.Tabs,
        }
    },
    watch:{
        defaultIndex: function(newVal, oldVal){
            this.Tabs.active = newVal
            this.Contents.active = newVal
        }
    }
}
</script>