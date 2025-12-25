<template>
    <div class="flex flex-col w-full h-full items-center justify-center border border-gray-200">
        <image-upload/>
        <p v-if="!noText" class="mt-2 text-gray-400 text-sm text-center">
            {{$t('no_picture')}}
        </p>
    </div>
</template>

<script>
    import ImageUpload from "./Svg/ImageUpload";
    export default {
        name: "NoPicture",
        components: {ImageUpload},
        props:{
            noText:{
                type:Boolean,
                default:false
            }
        }
    }
</script>

<style scoped>

</style>