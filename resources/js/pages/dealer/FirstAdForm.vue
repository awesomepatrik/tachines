<template>
    <div>
        <div class="bg-white mb-4 flex flex-col pb-4">
            <h1 class="form-title">{{$t('create_an_advertisement')}}</h1>
            <div class="create">
                <div @click="single = true" class="create__list_container">
                    <div class="create__list" :class="{ create__list_single: single }">
                        <h2 class="create__list_title">{{$t('place_a_single_advertisement')}}</h2>
                        <div class="create__list_bg">
                            <Construction :width="80" :height="80"/>
                            <div v-if="single" class="absolute -left-0 -bottom-0 text-white">
                                <EdgeLast :width="15" :height="15"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div @click="single = false" class="create__list_container">
                    <div
                            class="create__list"
                            :class="{ create__list_notsingle: !single }"
                    >
                        <h2 class="create__list_title">{{$t('create_multiple_advertisements')}}</h2>
                        <div class="create__list_bg multiple">
                            <div class="create__list_multiple_svg">
                                <Construction
                                        v-for="(v, k) in multiplesCnt"
                                        :key="k"
                                        :width="80"
                                        :height="80"
                                />
                            </div>
                            <div v-if="!single" class="absolute -left-0 -bottom-0 text-white">
                                <EdgeLast :width="15" :height="15"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full flex justify-center my-5">
                <button-blue :handleClick="nextForm">{{$t('continue')}}</button-blue>
            </div>
        </div>

        <div id="bottom" class="bg-white mb-20 flex flex-col pb-20">
            <h1 class="form-title">{{$t('with_tachines_you_are_guaranteed')}}</h1>
            <div
                    class="
          flex flex-col
          md:flex-row
          w-10/12
          mx-auto
          items-center
          justify-between
        "
            >
                <div class="flex w-full flex-col justify-center items-center mb-5">
                    <div class="bottom-icon mb-3">
                        <handshake :width="24" :height="24"/>
                    </div>
                    <p class="font-bold text-sm text-center">{{$t('customer_friendly')}}</p>
                </div>
                <div class="flex w-full flex-col justify-center items-center mb-5">
                    <div class="bottom-icon mb-3">
                        <pie-chart :width="24" :height="24"/>
                    </div>
                    <p class="font-bold text-sm text-center">{{$t('affordable')}}</p>
                </div>
                <div class="flex w-full flex-col justify-center items-center mb-5">
                    <div class="bottom-icon mb-3">
                        <man :width="24" :height="24"/>
                    </div>
                    <p class="font-bold text-sm text-center">{{$t('effective_communication')}}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import Container from "../../components/Container.vue";
    import Star from "../../components/Svg/Star.vue";
    import Construction from "../../components/Svg/Construction.vue";
    import EdgeLast from "../../components/Svg/EdgeLast.vue";
    import * as advertisementContants from "../../constants/advertisement";
    import Handshake from "../../components/Svg/Handshake";
    import PieChart from "../../components/Svg/PieChart";
    import Man from "../../components/Svg/Man";

    export default {
        middleware: "auth",
        data: () => ({
            single: true,
            hApiKey: advertisementContants.HUBSPOT_API_KEY,
        }),
        computed: {
            multiplesCnt() {
                let cnt = [];
                for (let i = 1; i <= 40; i++) {
                    cnt.push({});
                }

                return cnt;
            },
        },
        components: {
            Man,
            PieChart,
            Handshake,
            Container,
            Construction,
            EdgeLast,
            ButtonBlue,
            Star,
        },
        async mounted() {
            await this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async nextForm() {
                // await this.$store.dispatch("global/setLoading", true);
                if (this.single) {
                    await this.sendMessage("Attempted to create new single advertisement");
                    await this.$store.dispatch(
                        "advertisement/clearPayloadAds"
                    );
                    this.$router.push({name: "dealer.secondAdForm"});
                } else {
                    await this.sendMessage("Attempted to create multiple advertisements");
                    this.$router.push({name: "contact"});
                }
            },

            async sendMessage(message) {
                await axios
                    .post("/api/hubspot/createNote", {message: message})
                    .then(async (response) => {
                        if (response.data.success === false) {
                            await this.$store.dispatch("global/setLoading", false);
                            this.$toast.open({
                                message:
                                "<h2>Error!</h2> <p><small>" +
                                response.data.message +
                                "</small></p>",
                                type: "error",
                                position: "top-right",
                            });
                        }
                    })
                    .catch(async (e) => {
                        await this.$store.dispatch("global/setLoading", false);
                        this.$toast.open({
                            message: "<h2>Error!</h2> <p><small>" + e + "</small></p>",
                            type: "error",
                            position: "top-right",
                        });
                    });
            },
        },
    };
</script>

<style lang="scss" scoped>
    .create {
        @apply md:mt-[-1.1rem] md:w-[38.5rem] grid grid-cols-1 lg:grid-cols-2 mx-auto gap-5;
    }

    .create__list_container {
    }

    .create__list .create__list_bg svg {
        @apply w-[25%];
    }

    .create__list {
        @apply flex flex-col items-center w-full xl:w-auto p-4 cursor-pointer transition-all duration-200;
    }

    .create__list_single {
        @apply border border-black;
    }

    .create__list_notsingle {
        @apply border border-black;
    }

    .create__list_bg {
        @apply relative bg-[#f0f9ff] w-[14rem] flex justify-center h-[7.6rem] items-center;
    }

    .create__list_title {
        @apply font-headline text-[1.12rem] font-bold mb-5;
    }

    .create__list_multiple_svg {
        @apply grid grid-cols-8 w-full h-full;
    }

    .create__list_multiple_svg svg {
        @apply h-4 w-4 mx-auto #{!important};
    }

    .create__list .create__list_bg.multiple {
        @apply p-2;
    }

    #bottom .form-title {
        @apply text-center mb-8;
    }

    #bottom .bottom-icon {
        @apply bg-blue-700 flex items-center rounded-full w-20 h-20 justify-center;
    }

    #bottom .bottom-icon svg {
        @apply w-[2.1rem] h-[2.1rem];
    }

    #bottom .bottom-icon + p {
        @apply text-[1.3rem] font-headline;
    }
</style>
