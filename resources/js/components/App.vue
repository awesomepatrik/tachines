<template>
    <div id="app">
        <!--<loading ref="loading"/>-->
        <div class="vld-parent">
            <loading :active.sync="isLoad"
                     :is-full-page="fullPage">

            </loading>
        </div>

        <transition name="page" mode="out-in">
            <component :is="layout" v-if="layout"/>
        </transition>
    </div>
</template>

<script>
    // import Loading from './Loading'
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    // Load layout components dynamically.
    const requireContext = require.context('~/layouts', false, /.*\.vue$/)

    const layouts = requireContext.keys()
        .map(file =>
            [file.replace(/(^.\/)|(\.vue$)/g, ''), requireContext(file)]
        )
        .reduce((components, [name, component]) => {
            components[name] = component.default || component
            return components
        }, {})

    export default {
        el:'#app',
        components: {
            Loading
        },

        data: () => ({
            layout: null,
            defaultLayout: 'main',
            fullPage:true,
        }),

        metaInfo() {
            const {appName} = window.config

            return {
                title: appName,
                titleTemplate: `%s · ${appName}`
            }
        },
        mounted() {
            this.$loading = this.$refs.loading
        },
        methods: {
            /**
             * Set the application layout.
             *
             * @param {String} layout
             */
            setLayout(layout) {
                if (!layout || !layouts[layout]) {
                    layout = this.defaultLayout
                }

                this.layout = layouts[layout]
            }
        },
        computed: {
            isLoad(){
                return this.$store.state.global.isLoading;
            }
        },
    }
</script>

<style lang='scss'>
.card-cls {
    &:hover {
        border: 1px solid black !important;
    }
    @apply transition duration-300
}
.form-container {
    @apply md:mx-auto mx-4 md:w-[30rem] md:px-10
}
.form-title {
    @apply font-headline mx-auto text-center md:text-[2.1rem] text-3xl font-bold md:pt-[4.6rem] md:pb-10 py-4 mb-5
}
.form-right-title {
    @apply mx-auto text-[1.8rem] font-bold pt-10 pb-5 mb-5 text-center font-headline
}
.form-right-title-2 {
    @apply mx-auto text-[1.8rem] font-bold pt-10 mb-5 font-headline
}
.form-right-steps {
    @apply flex items-baseline ml-8
}
.form-right-steps p {
    @apply font-headline text-[1.4rem] text-[#c4c4c4]
}
.form-right-steps .form-right-step-checked + div p {
    @apply text-black
}
.form-progress-bar-container {
   @apply my-5 mr-8
}
.field-wrapper {
    @apply flex flex-col align-baseline
}
</style>
