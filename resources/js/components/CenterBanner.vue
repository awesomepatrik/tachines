<template>
    <a @click="clickBanner(banner.id)" :href="banner.banner_link" target="_blank">
        <img :src="banner.banner_url" class="object-contain w-full">
    </a>
</template>

<script>
    export default {
        name: "CenterBanner",
        props:{
            banner:{
                type:Object,
                default:{}
            }
        },
        methods:{
            async clickBanner(id){
                await axios.post('/api/bannerClicked',{id:id}).then(response =>{}).catch(reason =>{
                    console.log(reason);
                })
            },
        }
    }
</script>

<style scoped>

</style>