<template>
    <img :src="src" :class="extraCss" />
</template>

<script>
    export default {
        props: {
            src: {
                type: String,
                default: null
            },
            extraCssClass: { type: String, default: null },
        },
        computed:{
            extraCss(){
                return  [
                    'block m-0 mb-3',
                    this.extraCssClass,
                ]
            }
        }
    }
</script>
