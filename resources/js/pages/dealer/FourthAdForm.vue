<template>
    <div class="grid grid-cols-1 lg:grid-cols-1 xl:grid-cols-3 gap-4">
        <div
                class="col-span-1 lg:col-span-1 xl:col-span-2 mb-3 flex flex-col pb-3"
        >
            <div class="bg-white mb-3 pb-[4.6rem]">
                <h1 class="form-title">
                    {{$t('add_photos')}}
                </h1>
                <div class="px-0 lg:px-5 xl:px-5 mt-[-2rem] w-[75%] mx-auto">
                    <image-uploader
                            :value="payload.images"
                            @input="upateImages"
                            @remove="removeImage"
                    />
                </div>
            </div>
            <div class="bg-white mb-3 pb-3">
                <h1 class="form-title">
                    {{$t('add_video')}}
                </h1>
                <div class="px-0 lg:px-5 xl:px-5 mt-[-2rem] w-[75%] mx-auto">
                    <Input
                            label="Video Url"
                            v-model="payload.video_url"
                            id="field-name"
                    />

                    <VideoEmbed :url="payload.video_url"/>
                </div>
                <div class="w-full flex justify-center my-5 gap-4">
                    <button-blue :handleClick="previousForm">{{$t('back')}}</button-blue>
                    <button-blue :handle-click="nextForm">{{$t('continue')}}</button-blue>
                </div>
            </div>
        </div>
        <div class="col-span-1">
            <div class="bg-white mb-3">
                <h2 class="form-right-title">
                    {{$t('place_your_advertisement')}}
                </h2>
                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div
                                class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10"
                        >
                            <Check :width="14" :height="14"/>
                        </div>
                        <div
                                class="line w-0.5 bg-blue-700 absolute h-full z-0 left-0 right-0 mx-auto"
                        ></div>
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
                        <div class="line w-0.5 bg-blue-700 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('basic_information')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <span class="text-white font-bold">3</span>
                        </div>
                        <div class="line w-0.5 bg-gray-300 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('photo_and_video')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="relative mr-5 w-6 pb-10">
                        <div class="bg-gray-300 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <span class="text-white font-bold">4</span>
                        </div>
                        <div class="line w-0.5 bg-gray-300 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('payment')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="relative mr-5 w-6 pb-10">
                        <div
                                class="bg-gray-300 flex items-center w-6 h-6 justify-center mr-5 z-10"
                        >
                            <span class="text-white font-bold">5</span>
                        </div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('public_advertisement')}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white pl-8 pb-5 pr-8 mb-10">
                <h2 class="form-right-title-2">
                    {{$t('advertisement_quality')}}
                </h2>
                <p class="text-sm">
                    {{$t('fill_out_as_much_possible')}}
                </p>
                <div class="form-progress-bar-container">
                    <ProgressBar :progress="80"/>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import FooterLayout from "../../components/Footer/FooterLayout.vue";
    import Container from "../../components/Container.vue";
    import Check from "../../components/Svg/Check.vue";
    import ImageUploader from "../../components/Fields/ImageUploader.vue";
    import VideoEmbed from "../../components/Fields/VideoEmbed.vue";
    import ProgressBar from "../../components/ProgressBar.vue";
    import Input from "../../components/Fields/Input.vue";
    import {mapGetters} from "vuex";

    export default {
        middleware: "auth",
        data: () => ({
            payload: {},
            currentPayloads: [],
            images: new FormData(),

        }),
        components: {
            Check,
            Container,
            ImageUploader,
            Input,
            ButtonBlue,
            FooterLayout,
            ProgressBar,
            VideoEmbed,
        },
        computed: mapGetters({
            advertisementPayload: "advertisement/payload",
            token: "auth/token",
        }),
        mounted() {
            this.payload = this.advertisementPayload;
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            upateImages(event) {
                this.payload.stateImages = event;
            },
            removeImage(event) {
                this.payload.images = this.payload.images.filter((x) => x !== event);
            },
            async saveAds() {
                let that = this;

                await axios
                    .post("/api/dealer/ads/save", this.payload)
                    .then(async (response) => {
                        if (response.data.success) {
                            this.payload.id = response.data.result.id;

                            if (this.payload.stateImages.length > 0) {

                                let formData = new FormData;
                                formData.append('advertisementId',response.data.result.id)
                                this.payload.stateImages.forEach(function(image,index){
                                    formData.append(`images[${index}]`,image)
                                });
                                await this.saveImages(formData);
                                if (this.payload.paid || this.payload.auto) {
                                    that.$router.push({name: this.payload.current_route});
                                } else {
                                    that.$router.push({name: "dealer.adFormList"});
                                    // await this.goToFinalPage(this.payload.id);
                                }
                                this.payload.stateImages = [];
                            } else {
                                if (this.payload.paid || this.payload.auto) {
                                    that.$router.push({name: this.payload.current_route});
                                } else {
                                    that.$router.push({name: "dealer.adFormList"});
                                    // await this.goToFinalPage(this.payload.id);
                                }
                            }

                        } else {
                            console.log(response.data.message);
                            that.$store.dispatch("global/setLoading", false);
                        }
                    })
                    .catch(async (e) => {
                        console.log(e);
                        that.$store.dispatch("global/setLoading", false);
                    });
            },
            async saveImages(formData) {
                await axios
                    .post("/api/dealer/ads/save_image", formData)
                    .then((response) => {
                        if (response.data.success) {
                            console.log("successfully save image");
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },

            async goToFinalPage(id) {
                await axios
                    .post("/api/dealer/ads", {
                        search: "",
                        count: this.count,
                        filter: {id: id},
                    })
                    .then(async (response) => {
                        if (response.data.success) {
                            await this.$store.dispatch("advertisement/setCurrentPaidAds", response.data.result.data);
                            await this.fakePayment(response.data.result.data[0].user.id, response.data.result.data[0].id)
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },

            async fakePayment(user_id, ads_id) {
                var config = {
                    method: "post",
                    url: "/api/payments/fake",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify({
                        client_id: user_id,
                        advertisement_id: ads_id,
                        paid: true,
                    }),
                };

                axios(config)
                    .then((response) => {
                        if (response.data.success) {
                            this.$router.push({name: "dealer.publishAdForm"});
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },

            async nextForm() {
                await this.$store.dispatch("global/setLoading", true);
                await this.saveAds();
            },
            previousForm() {
                this.$router.push({name: "dealer.thirdAdForm"});
            },
        },
    };
</script>
