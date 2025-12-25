<template>
    <a :href="href" @click.prevent="setEvents" class="flex items-center text-gray-500 text-sm md:text-[0.6rem]">
        <span class="block mr-2">{{ text }}</span>
        <chevron-right v-if="!first || !last" svgClass="text-[0.6rem] mr-2" :width="10" :height="10"></chevron-right>
    </a>
</template>

<script>

import ChevronRight from '../../components/Svg/ChevronRight.vue'

export default {
    components: { ChevronRight },
    props: {
        href: {
            type: String,
            default: '/'
        },
        text: {
            type: String,
            default: 'Home',
        },
        first: {
            type: Boolean,
            default: true,
        },
        last: {
            type: Boolean,
            default: false,
        },
        category:{
            type:Object,
            default: null
        },
    },
    methods:{
        setEvents(){
            this.$emit('getCategory',this.category);
            this.$emit('getText', this.text)
        }
    }
}
</script>
