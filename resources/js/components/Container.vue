<template>
    <div class="main-container">

        <div class="col-span-1 md:col-span-1 relative hidden md:block">

            <div class="sticky-side-container">

                <div class="flex w-full h-full bg-blue-200 mb-10 aspect-w-1 aspect-h-1" v-if="!banners.left_top"></div>
                <div class="flex w-full h-full mb-10 aspect-w-1 aspect-h-1" v-if="banners.left_top">
                    <a @click="clickBanner(banners.left_top.id)" :href="banners.left_top.banner_link !== null ? banners.left_top.banner_link : '#' " target="_blank" class="flex justify-end items-center">
                        <img :src="banners.left_top.banner_url"  class="object-none md:object-scale-down h-full w-full">
                    </a>
                </div>

                <div class="flex w-full h-full bg-blue-200 mb-10 aspect-w-1 aspect-h-1" v-if="!banners.left_bottom"></div>
                <div class="flex w-full h-full mb-10 aspect-w-1 aspect-h-1" v-if="banners.left_bottom">
                    <a @click="clickBanner(banners.left_bottom.id)" :href="banners.left_bottom.banner_link !== null ? banners.left_bottom.banner_link : '#' " target="_blank" class="flex justify-end items-center">
                        <img :src="banners.left_bottom.banner_url"  class="object-none md:object-scale-down h-full w-full">
                    </a>
                </div>
            </div>

        </div>

        <div class="col-span-12 md:col-span-6 px-3 lg:px-0">

            <div class="ads bg-blue-100 mb-3 h-52 " v-if="!banners.top">
            </div>

            <template  v-if="banners.top">
                <a @click="clickBanner(banners.top.id)" :href="banners.top.banner_link !== null ? banners.top.banner_link : '#' " target="_blank">
                    <img :src="banners.top.banner_url"  class="object-contain w-full  mb-10" v-if="banners.top">
                </a>
            </template>
            <slot></slot>

        </div>

        <div class="col-span-1 md:col-span-1 relative hidden md:block">

            <div class="sticky-side-container">
                <div class="flex w-full bg-blue-200 h-full mb-10 aspect-w-1 aspect-h-1" v-if="!banners.right_top" ></div>
                <div class="flex w-full h-full mb-10 aspect-w-1 aspect-h-1" v-if="banners.right_top">
                    <a @click="clickBanner(banners.right_top.id)" :href="banners.right_top.banner_link !== null ? banners.right_top.banner_link : '#' " target="_blank" class="flex justify-start items-center">
                        <img :src="banners.right_top.banner_url" class="object-none md:object-scale-down w-full h-full">
                    </a>
                </div>

                <div class="flex w-full bg-blue-200 h-full mb-10 aspect-w-1 aspect-h-1" v-if="!banners.right_bottom" ></div>
                <div class="flex w-full h-full  mb-10 aspect-w-1 aspect-h-1" v-if="banners.right_top">
                    <a @click="clickBanner(banners.right_bottom.id)" :href="banners.right_bottom.banner_link !== null ? banners.right_bottom.banner_link : '#' " target="_blank" class="flex justify-start items-center">
                        <img :src="banners.right_bottom.banner_url" class="object-none md:object-scale-down w-full h-full">
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import {mapGetters} from "vuex";

    export default {
        name: "container",
        data(){
            return {
                banners:{
                    top: null,
                    left_top: null,
                    left_bottom: null,
                    right_top: null,
                    right_bottom: null
                }
            }
        },
        computed: {
        },
        mounted(){
            this.loadBannerAds()
        },
        methods: {
            async loadBannerAds() {

                await axios.post('/api/bannerAds').then((response) => {
                    if (response.data.success) {
                        this.banners.top  = response.data.result.top;
                        this.banners.left_top = response.data.result.left_top;
                        this.banners.left_bottom = response.data.result.left_bottom;
                        this.banners.right_top = response.data.result.right_top;
                        this.banners.right_bottom = response.data.result.right_bottom;
                    }
                }).catch((reason) => {
                    this.error = reason;
                });
            },
            async clickBanner(id){
                await axios.post('/api/bannerClicked',{id:id}).then(response =>{}).catch(reason =>{
                    console.log(reason);
                })
            }
        }
    }
</script>
<style lang="scss" scoped>
    .main-container {
        @apply  grid grid-cols-12 md:grid-cols-8 bg-gray-100 mt-[7rem]
        }

    .sticky-side-container {
        @apply  sticky top-[7rem] pb-20 flex flex-col h-screen mx-3
        }
</style>
