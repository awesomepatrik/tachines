<template>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="final-form-container">
            <div class="">
                <div class="flex items-center justify-center w-full pt-12">
                    <div class="btn bg-blue-700 btn-blue flex items-center w-12 h-12 justify-center z-10 relative">
                        <Check :width="20" :height="20"/>
                    </div>
                </div>
                <h1 class="form-title">{{$t('successfully_create_advertisement')}} !</h1>

                <p class="text-center mb-2">{{$t('share_your_advertisement')}} !</p>

                <div class="flex items-center justify-center w-1/2 mx-auto">
                    <a href="#"
                       class="rounded-full flex items-center justify-center text-white w-8 h-8 bg-blue-300 mr-2">
                        <Facebook/>
                    </a>
                    <a href="#"
                       class="rounded-full flex items-center justify-center text-white w-8 h-8 bg-blue-300 mr-2">
                        <Twitter/>
                    </a>
                    <a href="#"
                       class="rounded-full flex items-center justify-center text-white w-8 h-8 bg-blue-300 mr-2">
                        <Instagram/>
                    </a>
                    <a href="#" class="rounded-full flex items-center justify-center text-white w-8 h-8 bg-blue-300">
                        <Link/>
                    </a>
                </div>
                <div class="final-form-card-container">
                    <!--<card-wrapper extra-css="border-black">-->
                        <!--<card-thumb src="https://placeimg.com/640/480/tech"/>-->
                        <!--<card-body>-->
                            <!--<h3 class="font-bold mb-2">Scania P380 6x4 CIFA</h3>-->
                            <!--<card-specs label="Year from:" value="2020"/>-->
                            <!--<card-specs label="Miles:" value="200.000km"/>-->
                            <!--<card-specs label="Location:" value="Pandrup, Denmark"/>-->
                        <!--</card-body>-->
                        <!--<card-footer>-->
                            <!--<button-black class="text-xs" href="#">Read more</button-black>-->
                            <!--<button-blue href="#">Call for a price</button-blue>-->
                        <!--</card-footer>-->
                    <!--</card-wrapper>-->
                    <advertisement-card
                            :advertisement="ad"
                            v-for="ad in currentPaidAds"
                            v-bind:key="ad.id"
                            @click="viewDetails(ad)"
                    >
                    </advertisement-card>

                    <div class="w-full flex justify-center items-center my-4">
                        <button-black v-if="currentPaidAds.length == 1" extra-css="mx-2" :handleClick="() => handleclick(this.currentPaidAds)">{{$t('go_to_ad')}}</button-black>
                        <button-blue extra-css="mx-2" to="/dealer/firstAdForm">{{$t('create_new_ad')}}</button-blue>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-1">
            <div class="bg-white mb-3">
                <h2 class="form-right-title">{{$t('place_your_advertisement')}}</h2>

                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <Check :width="14" :height="14"/>
                        </div>
                        <div class="line w-0.5 bg-blue-700 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('choose_your_category')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <Check :width="14" :height="14"/>
                        </div>
                        <div class="line w-0.5 absolute bg-blue-700 h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('basic_information')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <Check :width="14" :height="14"/>
                        </div>
                        <div class="line w-0.5 bg-blue-700 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('photo_and_video')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <Check :width="14" :height="14"/>
                        </div>
                        <div class="line w-0.5 bg-blue-700 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('payment')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <!-- <span class="text-white font-bold">4</span> -->
                            <Check :width="14" :height="14"/>
                        </div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('public_advertisement')}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white pl-8 pb-5 pr-8 mb-10">
                <h2 class="form-right-title-2">{{$t('advertisement_quality')}}</h2>
                <p class="text-sm">
                    {{$t('fill_out_as_much_possible')}}
                </p>
                <div class="form-progress-bar-container">
                    <ProgressBar :progress="100"/>
                </div>
            </div>
        </div>
    </div>

</template>

<script>
    import ButtonBlue from '../../components/Button/ButtonBlue.vue'
    import Check from '../../components/Svg/Check.vue'
    import ProgressBar from '../../components/ProgressBar.vue'
    import Input from '../../components/Fields/Input.vue'
    import Facebook from '../../components/Svg/Facebook.vue'
    import Twitter from '../../components/Svg/Twitter.vue'
    import Link from '../../components/Svg/Link.vue'
    import Instagram from '../../components/Svg/Instagram.vue'
    import CardWrapper from '../../components/Card/CardWrapper.vue'
    import CardSpecs from '../../components/Card/CardSpecs.vue'
    import CardThumb from '../../components/Card/CardThumb.vue'
    import CardButtons from '../../components/Card/CardButtons'
    import CardBody from '../../components/Card/CardBody.vue'
    import CardFooter from '../../components/Card/CardFooter.vue'
    import ButtonBlack from '../../components/Button/ButtonBlack.vue'
    import AdvertisementCard from "../../components/Card/AdvertisementCard";
    import {mapGetters} from 'vuex';

    export default {
        data: () => ({
            images: [],
            videoUrl: null,
        }),
        components: {
            AdvertisementCard,
            Check,
            Input,
            Facebook,
            Twitter,
            Link,
            Instagram,
            ButtonBlue,
            ProgressBar,
            CardWrapper,
            CardBody,
            CardFooter,
            CardSpecs,
            CardThumb,
            CardButtons,
            ButtonBlack,
        },
        mounted(){
            this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            nextForm() {
                console.log(this.images)
            },
            viewDetails(ad) {
                this.$router.push({name: 'details', params: {
                        dealer: ad.user.slug,
                        maincategory:ad.category.slug,
                        category:ad.category.hierarchy[1].slug,
                        slug:ad.slug
                    }
                })
            },
            handleclick(ad) {
                this.$router.push({name: 'details', params: {
                        dealer: ad[0].user.slug,
                        maincategory:ad[0].category.slug,
                        category:ad[0].category.hierarchy[1].slug,
                        slug:ad[0].slug
                    }
                })
            }
        },
        computed:{
            ...mapGetters({
                currentPaidAds :'advertisement/currentPaidAds'
            })
        }
    }
</script>

<style lang="scss" scoped>
    .form-title {
        @apply max-w-[28rem] mb-0 pb-[1.6rem] pt-[3.4rem]
    }
    .final-form-card-container {
        @apply flex items-center justify-center mt-10 mx-auto md:mb-10 mb-3 flex-wrap
    }
    .final-form-card-container .card-wrapper {
        @apply transition-colors duration-200 max-w-[19rem] m-4 border border-black hover:border-transparent #{!important}
    }
    .final-form-container {
        @apply col-span-1 lg:col-span-2 md:mb-20 flex flex-col md:pb-10 pb-2 mb-2
    }
    .final-form-container > div {
        @apply bg-white md:mb-10 md:pb-10 mb-3
    }
</style>