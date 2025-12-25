<template>
    <div :class="wrapperCss">
        <div class="aspect-w-1 aspect-h-1 ">
            <template v-if="img.indexOf('gravatar') > -1">
                <div class="absolute rounded-full overflow-hidden">
                    <img class="w-full object-contain h-full" :src="img"/>
                </div>
            </template>
            <template v-else>
                <div class="absolute overflow-hidden">
                    <img class="w-full object-contain h-full" :src="img"/>
                </div>
            </template>

        </div>
    </div>
</template>

<script>
export default {
    props: {
        img: {
            type: String
        },
        extraCss: {
            type: String,
            default: ''
        }
    },
    computed:{
        wrapperCss(){
            return [
                'user-pic',
                this.extraCss
            ]
        }
    }
}
</script>

<style lang="scss" scoped>
.user-pic {
    @apply  w-full max-w-[125px]  mb-3
}
</style>