<template>
    <div class="grid grid-cols-1 lg:grid-cols-3 xl:grid-cols-3 gap-4">
        <div class="col-span-1 lg:col-span-2 xl:col-span-2 mb-20 flex flex-col pb-10">
            <div class="bg-white mb-10 pb-10">
                <h1 class="form-title">
                    {{$t('ads_overview')}}
                </h1>

                <div class="flex flex-col items-center p-4">
                    <label class="text-lg font-semibold mr-3">{{$t('choose_package')}}:</label>
                    <RoundedSelectCustom
                            :options="prodpackage.options"
                            :value="prodpackage.selected"
                            @input="packageSelection"
                    />
                </div>
                <div class="flex items-center justify-center w-full p-4 mx-auto">
                    <div class="overflow-x-auto w-full border border-gray-300">
                        <!-- Table -->
                        <table class="mx-auto max-w-4xl w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden ">
                            <thead class="bg-gray-50">
                            <tr class="text-gray-600 text-left">
                                <th class="font-semibold text-sm uppercase px-6 py-4"></th>
                                <th class="font-semibold text-sm uppercase px-6 py-4">
                                    {{$t('equipment')}}
                                </th>
                                <th class="font-semibold text-sm uppercase px-6 py-4">
                                    {{$t('category')}}
                                </th>
                                <!--<th class="font-semibold text-sm uppercase px-6 py-4">-->
                                    <!--Valid From - Till-->
                                <!--</th>-->
                                <!--<th class="font-semibold text-sm uppercase px-6 py-4 text-center">-->
                                    <!--Package-->
                                <!--</th>-->
                                <!--<th class="font-semibold text-sm uppercase px-6 py-4 text-center">-->
                                    <!--Price-->
                                <!--</th>-->
                                <th class="font-semibold text-sm text-right uppercase px-6 py-4">
                                    {{$t('active_ads_action')}}
                                </th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            <tr v-for="item in advertisements">
                                <td class="px-6 py-3">
                                    <input
                                            type="checkbox"
                                            v-model="item.selected"
                                            v-bind:id="item.id"
                                            @input="advertisementsToPay({
                                                packageID: prodpackage.selected,
                                                userID: item.user.id,
                                                adsID: item.id,
                                                selected: item.selected,
                                                package_duration: item.package_duration,
                                                type: 'check',
                                            })"
                                    />
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="inline-flex w-10 h-10">
                                            <template v-if="item.images.length > 1">
                                                <img class="w-10 h-10 object-cover rounded-full" :src="item.images.length > 0 ? item.images[0].image_url: ''"/>
                                            </template>
                                            <template v-else>
                                                <no-picture :no-text="true"/>
                                            </template>
                                        </div>
                                        <div>
                                            <p class="text-sm tracking-wide">
                                                {{ item.brand.name }}
                                            </p>
                                            <p class="text-gray-500 text-sm font-semibold tracking-wide">
                                                {{ item.model }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-sm">
                                    {{ getCategoryHierarchy(item.category.hierarchy)}}
                                </td>
                                <!--<td class="px-6 py-3 text-center">-->
                                    <!--<p class="text-sm tracking-wide">{{ item.package_start_date }}</p>-->
                                    <!-- - -->
                                    <!--<p class="text-sm tracking-wide">-->
                                        <!--{{ item.package_expiration_date }}-->
                                    <!--</p>-->
                                <!--</td>-->
                                <!--<td class="px-15 py-3 text-center">-->
                                    <!--<RoundedSelectCustom-->
                                            <!--:advertisement="item"-->
                                            <!--:options="prodpackage.options"-->
                                            <!--:value="item.package_type"-->
                                            <!--@input="advertisementsToPay"-->
                                    <!--/>-->
                                <!--</td>-->
                                <!--<td class="px-6 py-3 text-center text-sm tracking-wide">-->
                                    <!--{{ item.package_currency + " " + item.package_price }}-->
                                <!--</td>-->
                                <td class="px-6 py-3 text-right text-sm tracking-wide">
                                    <a
                                            href="#"
                                            @click.prevent="editAd(item.id)"
                                            class="text-purple-800 hover:underline"
                                    >{{$t('edit')}}</a
                                    >
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <infinite-loading @infinite="infiniteHandler" ref="InfiniteLoading">
                    <span slot="no-more">
                    <!-- <div class="flex justify-center -m-14 pb-10">
                      <div class="my-10 pt-7">
                        <span class="text-gray-600 text-center py-3"
                          >End of results</span
                        >
                      </div>
                    </div> -->
                    </span>
                    <span slot="no-results">
                    <!-- <div class="flex justify-center -m-14 pb-10">
                      <div class="my-10">
                        <span class="text-gray-600 text-center py-3">No result</span>
                      </div>
                    </div> -->
                    </span>
                </infinite-loading>

                <div class="flex items-center justify-center mb-5">
                    <button-blue extra-css="mr-3" :handle-click="newAd">
                        {{$t('new_ad')}}
                    </button-blue>
                    <button-blue extra-css="ml-3" :handle-click="checkout">
                        {{$t('proceed_to_payment')}}
                    </button-blue>
                </div>

                <hr class="mt-5"/>
                <div class="flex flex-col mb-5 mt-3">
                    <!--<div class="flex-row flex justify-start items-center pl-4 mt-2">-->
                        <!--<span class="text-sm mr-2 subpixel-antialiased font-bold">Total Paid :</span>-->
                        <!--<span class="text-sm subpixel-antialiased font-bold">{{ totals.totalSelectedQty }} / {{ totals.totalQty }}</span>-->
                    <!--</div>-->

                    <!--<div class="flex-row flex justify-end items-center pr-4 mt-2">-->
                        <!--<span class="text-sm mr-2 subpixel-antialiased font-bold">Sub-total :</span><span class="text-sm subpixel-antialiased font-bold">-->
                        <!--{{totals.subTotal}}-->
                        <!--</span>-->
                    <!--</div>-->

                    <!--<div class="flex-row flex justify-end items-center pr-4 mt-2">-->
                    <!--<span class="text-sm mr-2 subpixel-antialiased font-bold">VAT 21%:</span>-->
                        <!--<span class="text-sm subpixel-antialiased font-bold">{{totals.vat}}</span>-->
                    <!--</div>-->

                    <!--<div class="flex-row flex justify-end items-center pr-4 mt-2">-->
                        <!--<span class="text-sm mr-2 subpixel-antialiased font-bold">Grand Total:</span>-->
                        <!--<span class="text-sm subpixel-antialiased font-bold">{{totals.grandTotal}}</span>-->
                    <!--</div>-->

                    <div class="flex-row flex justify-end items-center pr-4 mt-2">
                        <span class="text-sm mr-2 subpixel-antialiased font-bold">Grand Total :</span><span class="text-sm subpixel-antialiased font-bold">
                            {{totals.subTotal}}
                        </span>
                    </div>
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
                    <ProgressBar :progress="100"/>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import Check from "../../components/Svg/Check.vue";
    import ProgressBar from "../../components/ProgressBar.vue";
    import Facebook from "../../components/Svg/Facebook.vue";
    import Twitter from "../../components/Svg/Twitter.vue";
    import Link from "../../components/Svg/Link.vue";
    import Instagram from "../../components/Svg/Instagram.vue";
    import CardWrapper from "../../components/Card/CardWrapper.vue";
    import CardSpecs from "../../components/Card/CardSpecs.vue";
    import CardThumb from "../../components/Card/CardThumb.vue";
    import CardButtons from "../../components/Card/CardButtons";
    import CardBody from "../../components/Card/CardBody.vue";
    import CardFooter from "../../components/Card/CardFooter.vue";
    import ButtonBlack from "../../components/Button/ButtonBlack.vue";
    import {mapGetters} from "vuex";
    import Select from "../../components/Fields/Select";
    import RoundedSelectCustom from "../../components/Fields/RoundedSelectCustom.vue";
    import {loadStripe} from "@stripe/stripe-js";
    import moment from "moment";
    import RoundedSelect from "../../components/Fields/RoundedSelect";
    import * as globals from "../../constants/advertisement";
    import InfiniteLoading from "vue-infinite-loading";
    import NoPicture from "../../components/NoPicture";

    export default {
        data: () => ({
            images: [],
            videoUrl: null,
            advertisements: [],
            page: 1,
            count: 10,
            form_data: {
                search: "",
                count: "10",
                filter: {
                    category: "",
                    brand: "",
                    currency_id: "",
                    subcategory: "",
                    paid: "0",
                    auto: "0",
                },
            },
            payments: [],
            totals: {
                subTotal: 0,
                vat: 0,
                grandTotal: 0,
                totalQty: 0,
                totalSelectedQty: 0,
            },
            prodpackage: {
                selected: 1,
                options: [],
            },
            checked: false,
            publishableKey: process.env.MIX_STRIPE_PUBLISHABLE_KEY,
            secretKey: process.env.MIX_STRIPE_SECRET_KEY,
            taxRates: globals.STRIPE_TAX_RATES,
            loading: false,
            lineItems: [],
            successURL: globals.STRIPE_SUCCESS_URL,
            cancelURL: globals.STRIPE_CANCEL_URL,
            stripePromise: "",
            packageSelected:{
                isSubscription:1,
                priceId:'price_1KYXxFAEzjaOyKILNtlRuG69'
            },
            successfullPayments:[]
        }),
        components: {
            NoPicture,
            RoundedSelect,
            RoundedSelectCustom,
            Select,
            Check,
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
            loadStripe,
            InfiniteLoading,
        },
        computed: {
            ...mapGetters({
                payload: "advertisement/payload",
                user: "auth/user"
            }),
        },
        created() {
            if (this.$refs.InfiniteLoading) {
                this.$refs.InfiniteLoading.stateChanger.reset();
            }
        },
        methods: {
            async nextForm() {
                let that = this;

                this.advertisements.forEach(async (value, index) => {
                    if (value.selected === true || value.selected === 1 && value.package_type !== 0) {
                        let config = {
                            method: "post",
                            url: "/api/payments/success",
                            headers: {
                                "Content-Type": "application/json",
                            },
                            data: JSON.stringify({
                                client_id: value.user.id,
                                advertisement_id: value.id,
                                package_type: value.package_type,
                                ref_no: that.$route.query.session_id,
                                paid: true,
                            }),
                        };

                        await axios(config)
                            .then((response) => {
                                that.successfullPayments.push(...response.data.result);
                            })
                            .catch((reason) => {
                                this.error = reason;
                            });
                    }
                });


                let sessionID = this.$route.query.session_id;
                let secretKey = this.secretKey;
                let configSession = {
                    method: "get",
                    url: "https://api.stripe.com/v1/checkout/sessions/" + sessionID,
                    headers: {
                        Authorization: "Bearer " + secretKey,
                    },
                };

                await axios(configSession)
                    .then(async function (response) {
                        let url = 'https://api.stripe.com/v1/payment_intents';
                        let param = {};
                        if(response.data.payment_intent){
                            url = url + '/'+ response.data.payment_intent;
                        }else{
                            param.amount = response.data.amount_total
                            param.currency = response.data.currency
                        }
                        var configReceipt = {
                            method: "post",
                            url:url,
                            params:param,
                            headers: {
                                Authorization: "Bearer " + secretKey,
                            },
                        };

                        await axios(configReceipt)
                            .then(function (response) {
                                var configSendReceipt = {
                                    method: "post",
                                    url: "/api/sendreceipt",
                                    headers: {
                                        "Content-Type": "application/json",
                                    },
                                    data: JSON.stringify({
                                        email: that.user.email,
                                        title: "Receipt from Tachines",
                                        message:
                                        '<h2>Below is your Stripe receipt link</h2><p><a href="#"> </a></p><p>&nbsp;</p>',
                                    }),
                                };
                                axios(configSendReceipt)
                                    .then((response) => {
                                    })
                                    .catch((reason) => {
                                        this.error = reason;
                                    });
                                that.$store.dispatch("advertisement/setCurrentPaidAds", that.successfullPayments);
                                that.$router.push({name: "dealer.publishAdForm"});
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    })
                    .catch(function (error) {
                        console.log(error);
                    });


            },
            async checkout() {
                // var taxRates = this.taxRates;
                var forPayment = [];
                let filteredData = this.advertisements.filter(
                    (item) => item.selected === 1 && item.package_type != 0
                );

                const adsCount = await this.getTotalAdsPaidCount();

                if ((adsCount.data.result.data.length + filteredData.length) <= 10) {
                    let that = this;
                    this.advertisements.reduce(function (res, value) {
                        if (value.selected === true || value.selected === 1  && that.prodpackage.selected !== 0) {
                            if (!res[that.packageSelected.priceId]) {
                                res[that.packageSelected.priceId] = {
                                    price: that.packageSelected.priceId,
                                    quantity: 0,
                                    // tax_rates: taxRates,
                                };
                                forPayment.push(res[that.packageSelected.priceId]);
                            }
                            res[that.packageSelected.priceId].quantity += 1;
                        }
                        return res;
                    }, {});

                    this.lineItems = forPayment;
                    // You will be redirected to Stripe's secure checkout page
                    if (forPayment.length > 0) {
                        this.$store.dispatch("global/setLoading", true);

                        const stripe = await loadStripe(this.publishableKey);

                        var qs = require("qs");
                        var data = qs.stringify({
                            payment_method_types: ["card"],
                            line_items: this.lineItems,
                            mode: this.packageSelected.isSubscription === 1 ? "subscription": "payment",
                            success_url: this.successURL,
                            cancel_url: this.cancelURL,
                        });
                        var config = {
                            method: "post",
                            url: "https://api.stripe.com/v1/checkout/sessions",
                            headers: {
                                Authorization: "Bearer " + this.secretKey,
                                "Content-Type": "application/x-www-form-urlencoded",
                            },
                            data: data,
                        };

                        axios(config)
                            .then(function (response) {
                                const sessionx = response.data;
                                stripe.redirectToCheckout({sessionId: sessionx.id});
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    } else {
                        this.$toast.open({
                            message:
                                "<h2>Unable to perform payment!</h2> <p>Please select an ad with package.</p> ",
                            type: "error",
                            position: "top-right",
                        });
                    }
                } else {
                    this.$toast.open({
                        message:
                            "<h2>Unable to perform payment!</h2> <p>You have already exceeded the maximum paid (10 ads).</p> ",
                        type: "error",
                        position: "top-right",
                    });
                }
            },
            newAd() {
                let newPayload = {
                    id: "",
                    category: "",
                    category_id: 1,
                    brand: "",
                    currency_id: 1,
                    opbygning: 0,
                    year: "",
                    mileage: "",
                    weight: "",
                    model: "",
                    stelnr: "",
                    aksel: "",
                    refnr: "",
                    price: "",
                    date_registered: "",
                    description: "",
                    details: [
                        {
                            category: "Registréring",
                            ad_details: [
                                {
                                    label: "Date Registered",
                                    value: "",
                                },
                                {
                                    label: "Last Sight",
                                    value: "",
                                },
                                {
                                    label: "Chassis Number",
                                    value: "",
                                },
                                {
                                    label: "Chassis Number",
                                    value: "",
                                },
                                {
                                    label: "Ref. nr.",
                                    value: "",
                                },
                                {
                                    label: "Registration Number",
                                    value: "",
                                },
                            ],
                        },
                        {
                            category: "Structural information",
                            ad_details: [
                                {
                                    label: "Net Weight",
                                    value: "",
                                },
                                {
                                    label: "Lastevne",
                                    value: "",
                                },
                                {
                                    label: "Total weight",
                                    value: "",
                                },
                                {
                                    label: "Wheelbase",
                                    value: "",
                                },
                                {
                                    label: "Shaft pressure",
                                    value: "",
                                },
                                {
                                    label: "Boogie",
                                    value: "",
                                },
                            ],
                        },
                        {
                            category: "Engine and Gearbox",
                            ad_details: [
                                {
                                    label: "HK",
                                    value: "",
                                },
                                {
                                    label: "Mileage",
                                    value: "",
                                },
                                {
                                    label: "Type of Gearbox",
                                    value: "",
                                },
                                {
                                    label: "Gearbox",
                                    value: "",
                                },
                                {
                                    label: "Euro Type",
                                    value: "",
                                },
                                {
                                    label: "Tank Number",
                                    value: "",
                                },
                                {
                                    label: "Tank Size",
                                    value: "",
                                },
                            ],
                        },
                        {
                            category: "Cabin",
                            ad_details: [
                                {
                                    label: "Cabinet Type",
                                    value: "",
                                },
                                {
                                    label: "Equipment Package",
                                    value: "",
                                },
                            ],
                        },
                        {
                            category: "Lastrum",
                            ad_details: [
                                {
                                    label: "Bund",
                                    value: "",
                                },
                                {
                                    label: "Ind.width",
                                    value: "",
                                },
                                {
                                    label: "Ind.length",
                                    value: "",
                                },
                                {
                                    label: "Ind.height",
                                    value: "",
                                },
                                {
                                    label: "Udv.width",
                                    value: "",
                                },
                                {
                                    label: "Udv.length",
                                    value: "",
                                },
                                {
                                    label: "Udv.height",
                                    value: "",
                                },
                                {
                                    label: "Tip",
                                    value: "",
                                },
                            ],
                        },
                    ],
                    bucketUrl: "https://tachines-s3-dev.s3.ap-southeast-1.amazonaws.com/",
                    stateImages: [],
                    images: [],
                    video_url: "",
                    selected: false,
                    paid: false,
                };

                this.$store.dispatch("advertisement/updateAdvertisement", newPayload);
                this.$router.push({name: "dealer.secondAdForm"});
            },
            async editAd(id) {
                let selectedPayload = {
                    id: "",
                    category: "",
                    category_id: 1,
                    brand: "",
                    currency_id: 1,
                    opbygning: 0,
                    year: "",
                    mileage: "",
                    weight: "",
                    model: "",
                    stelnr: "",
                    aksel: "",
                    refnr: "",
                    price: "",
                    date_registered: "",
                    description: "",
                    details: [
                        {
                            category: "Registréring",
                            ad_details: [
                                {
                                    label: "Date Registered",
                                    value: "",
                                },
                                {
                                    label: "Last Sight",
                                    value: "",
                                },
                                {
                                    label: "Chassis Number",
                                    value: "",
                                },
                                {
                                    label: "Chassis Number",
                                    value: "",
                                },
                                {
                                    label: "Ref. nr.",
                                    value: "",
                                },
                                {
                                    label: "Registration Number",
                                    value: "",
                                },
                            ],
                        },
                    ],
                    paid: false,
                    bucketUrl: "https://tachines-s3-dev.s3.ap-southeast-1.amazonaws.com/",
                    stateImages: [],
                    images: [],
                    video_url: "",
                    selected: false,
                };
                await axios
                    .post("/api/ads/details", {id: id})
                    .then((response) => {
                        if (response.data.success) {
                            selectedPayload.id = response.data.result.id;
                            selectedPayload.category = response.data.result.category.name;
                            selectedPayload.category_id = response.data.result.category.id;
                            selectedPayload.brand = response.data.result.brand.name;
                            selectedPayload.currency_id =
                                response.data.result.user.country.currency_id;
                            selectedPayload.opbygning =
                                response.data.result.subcategory !== null
                                    ? response.data.result.subcategory.id
                                    : 0;
                            selectedPayload.year = response.data.result.year;
                            selectedPayload.mileage = response.data.result.mileage;
                            selectedPayload.weight = response.data.result.weight;
                            selectedPayload.model = response.data.result.model;
                            selectedPayload.stelnr = response.data.result.stelnr;
                            selectedPayload.aksel = response.data.result.aksel;
                            selectedPayload.refnr = response.data.result.refnr;
                            selectedPayload.price = response.data.result.price;
                            selectedPayload.date_registered =
                                response.data.result.date_registered;
                            selectedPayload.description = response.data.result.description;
                            selectedPayload.paid = false;
                            let details = [];
                            response.data.result.details.forEach(function (item) {
                                let currObj = {
                                    category: item.category_details.name,
                                    ad_details: item.advertisment_details,
                                };
                                details.push(currObj);
                            });

                            selectedPayload.details = details;
                            selectedPayload.images = response.data.result.images.map(
                                (x) => x.image_url
                            );
                            // selectedPayload.stateImages = response.data.result.images.map(
                            //     (x) => x.image_url
                            // );
                            this.$store.dispatch(
                                "advertisement/updateAdvertisement",
                                selectedPayload
                            );
                            this.$router.push({name: "dealer.secondAdForm"});
                        } else {
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            async computeTotal(items) {
                const adsCount = await this.getTotalAdsPaidCount();
                let filteredData = items.filter(
                    (item) => item.selected === 1 && item.package_type != 0
                );

                this.totals.totalSelectedQty =
                    adsCount.data.result.data.length + filteredData.length;
                this.totals.totalQty = 10;

                let totalAmount = 0;
                this.totals.subTotal = (0.0).toFixed(2);
                this.totals.vat = (0.0).toFixed(2);
                this.totals.grandTotal = (0.0).toFixed(2);

                filteredData.forEach(function (item) {
                    totalAmount = totalAmount + parseFloat(item.package_price);
                });

                if (filteredData.length > 0) {
                    let vat = (totalAmount * 21) / 100;
                    this.totals.subTotal =
                        filteredData[0].package_currency + " " + totalAmount.toFixed(2);
                    this.totals.vat =
                        filteredData[0].package_currency + " " + vat.toFixed(2);
                    this.totals.grandTotal =
                        filteredData[0].package_currency +
                        " " +
                        (totalAmount + vat).toFixed(2);
                }
            },
            async getTotalAdsPaidCount() {
                const response = await axios.post("/api/dealer/ads", {
                    search: "",
                    count: this.count,
                    filter: {
                        category: "",
                        brand: "",
                        currency_id: "",
                        subcategory: "",
                        paid: "1",
                        auto: "0",
                        expired: "0",
                    },
                });

                return response;
            },

            async infiniteHandler($state) {
                var config = {
                    method: "post",
                    url: "/api/dealer/ads?page=" + this.page,
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify(this.form_data),
                };

                await axios(config)
                    .then((response) => {
                        if (response.data.result.data.length) {
                            this.page += 1;
                            this.count += 10;
                            this.advertisements.push(...response.data.result.data);
                            this.computeTotal(this.advertisements);
                            $state.loaded();
                        } else {
                            $state.complete();
                        }
                    })
                    .catch((reason) => {
                        this.error = reason;
                    })
                    .finally(() => {
                        this.$store.dispatch("global/setLoading", false);
                    });
            },

            async getUnpaidAdvertisements() {
                await axios
                    .post("/api/dealer/ads", {
                        search: "",
                        count: this.count,
                        filter: this.form_data.filter,
                    })
                    .then((response) => {
                        if (response.data.success) {
                            this.advertisements = response.data.result.data;
                            this.computeTotal(response.data.result.data);
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            packageSelection(e){
                let that = this;
                this.prodpackage.selected = e.id;
                this.packageSelected.isSubscription = e.is_subscription;
                this.packageSelected.priceId = e.api_price_id
                this.advertisements.forEach((value, index) => {
                    if (value.selected === true && value.package_type !== 0) {
                        this.advertisementsToPay({
                            packageID: that.prodpackage.selected,
                            userID: item.user.id,
                            adsID: item.id,
                            selected: item.selected,
                            package_duration: item.package_duration,
                            type: 'sel',
                        })
                    }
                });
            },
            async advertisementsToPay(event) {
                let dt = new Date();
                let config = {
                    method: "post",
                    url: "/api/payments",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify({
                        selected: event.type === "check" ? !event.selected : event.selected,
                        client_id: event.userID,
                        advertisement_id: event.adsID,
                        package_type: event.packageID ? event.packageID : 0,
                        payment_type: 1,
                        ref_no: "0",
                        expiration_date: event.packageID
                            ? moment(dt).add(event.package_duration, "M").format("YYYY-MM-DD")
                            : null,
                        expired: "0",
                    }),
                };

                axios(config)
                    .then((response) => {
                        this.getUnpaidAdvertisements();
                        this.$store.dispatch("global/setLoading", false);
                    })
                    .catch((reason) => {
                        this.error = reason;
                        this.$store.dispatch("global/setLoading", false);
                    });
            },
            async getProductList() {
                var config = {
                    method: "post",
                    url: "/api/packages",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify({
                        filter: {
                            id: "",
                            name: "",
                        },
                    }),
                };

                axios(config)
                    .then((response) => {
                        this.prodpackage.options = response.data.result;
                    })
                    .catch((reason) => {
                        this.error = reason;
                    });
            },
            getCategoryHierarchy(hierarchy){
                let category= '';
                if(hierarchy.length > 1){
                    hierarchy.forEach(function(item,index){
                        if((index < hierarchy.length - 1) )
                            category = category + item.name + ' -> ';
                        else
                            category = category + item.name;
                    })
                }else{
                    category = hierarchy[0].name;
                }

                return category;

            }
        },
        async mounted() {
            await this.getProductList();
            if (this.$route.query.session_id) {
                this.count = 1000;
                await this.getUnpaidAdvertisements();
                let filteredData = this.advertisements.filter(
                    (item) => item.selected === 1 && item.package_type != 0
                );

                this.$store.dispatch("advertisement/setCurrentPaidAds", filteredData);
                this.nextForm();
            }
            this.$store.dispatch("global/setLoading", false);
        },
    };
</script>
