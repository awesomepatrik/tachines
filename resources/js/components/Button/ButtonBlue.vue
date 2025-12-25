<template>
    <a v-if="href" :href="href" :target="target" :class="computedClasses" class="border-0 btn btn-blue bg-blue-700 text-white font-bold font-headline relative focus:outline-none focus:opacity-70">
        <slot />
    </a>

    <router-link v-else-if="to" :to="to" :class="computedClasses" class="border-0 btn btn-blue bg-blue-700 text-white font-bold font-headline relative focus:outline-none focus:opacity-70">
        <slot />
    </router-link>

    <button v-else @click.prevent="handleClick" :class="computedClasses" class="border-0 btn btn-blue bg-blue-700 text-white font-bold font-headline relative focus:outline-none focus:opacity-70">
        <slot />
    </button>
</template>

<script>
    export default {
        props: {
            to:{
                type: String,
                default: null
            },
            href: {
                type: String,
                default: null
            },
            handleClick: {
                type: Function,
                default: ()=>{

                },
            },
            size: {
                type: String,
                default: 'sm',
            },
            padding: {
              type: String,
              default: 'px-4 py-3'
            },
            extraCss: {
                type: String,
                default: null,
            },
            target: {
                type:String,
                default: '_self'
            }
        },
        data: () => ({
            sizes: {
                false: '',
                sm: 'text-xs',
                lg: 'text-sm',
                xl: 'text-base',
            },
        }),
        computed: {
            computedClasses() {
                return this.padding + ' ' + this.sizes[this.size] + ' ' + this.extraCss
            },
        }
    }
</script>
