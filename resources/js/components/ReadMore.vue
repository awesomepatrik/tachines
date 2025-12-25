<template>
    <div class="read-more">
        <div :class="[{ 'h-96': hide, }, { 'h-full': hide === false }]" class="transition duration-300 ease-in-out overflow-hidden relative">
            <slot />
            <div :class="[{ 'opacity-50': hide, }, { 'opacity-0': hide === false }]" class="absolute bottom-0 w-full bg-white h-24"></div>
        </div>
        <div class="flex w-full justify-center">
            <button-blue :handleClick="toggle">{{ cbuttonText }}</button-blue>
        </div>
    </div>
</template>

<script>
import ButtonBlue from './Button/ButtonBlue.vue'

    export default {
        props: {
            buttonText: {
                type: String,
                default: 'Read more',
            }
        },
        components: { ButtonBlue },
        data: () => ({
            hide: true,
        }),
        methods: {
            toggle() {
                this.hide = !this.hide
            },
        },
        computed: {
            isReadMore() {
                return this.buttonText == 'Read more'
            },
            cbuttonText() {
                if(this.isReadMore) {
                    if(this.hide === true) return this.$t('read_more')
                    else if(this.hide === false) return this.$t('read_less')
                }

                return this.buttonText
            }
        }
    }
</script>