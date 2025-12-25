<template>
    <div class="grid grid-cols-1 lg:grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="col-span-1 lg:col-span-1 xl:col-span-2 mb-20 flex flex-col pb-10">
            <form>
                <div class="bg-white mb-10 pb-10">
                    <h1 class="form-title">{{$t('basic_information')}}</h1>
                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Input
                                id="txtBrand"
                                v-model="brand"
                                :error="form.errors().has('brand')"
                                :message="form.errors().get('brand')"
                                :label="'*'+ $t('brand')"
                                wrapper-class="mb-3"
                        />
                        <Input
                                id="txtModel"
                                v-model="model"
                                :error="form.errors().has('model')"
                                :message="form.errors().get('model')"
                                label="*Model"
                                wrapper-class="mb-3"
                        />
                    </div>

                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Input
                                id="txtOpbygning"
                                v-model="payload.opbygning"
                                label="Opbygning"
                                wrapper-class="mb-3"
                        />

                        <Select
                                id="txtYear"
                                :label="'*'+$t('year')"
                                :error="form.errors().has('year')"
                                :message="form.errors().get('year')"
                                wrapper-class="mb-3"
                                v-model="year"
                                :options="yrsOptions"
                        />
                    </div>

                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Input
                                id="txtMileage"
                                v-model="payload.mileage"
                                :label="$t('mileage')"
                                wrapper-class="mb-3"
                        />
                        <Input
                                id="txtWeight"
                                v-model="payload.weight"
                                :label="$t('weight')"
                                wrapper-class="mb-3"
                        />
                    </div>

                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Input
                                id="txtStelnr"
                                v-model="payload.stelnr"
                                label="Stelnr"
                                wrapper-class="mb-3"
                        />
                        <Input
                                id="txtRefnr"
                                v-model="payload.refnr"
                                label="Refnr"
                                wrapper-class="mb-3"
                        />
                    </div>

                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Input
                                id="txtAksel"
                                v-model="payload.aksel"
                                :label="$t('axle')"
                                wrapper-class="mb-3"
                        />
                        <Select
                                id="txtCondition"
                                v-model="condition.selected"
                                :options="condition.options"
                                @input="conditionChanged"
                                :label="$t('stand')"
                                wrapper-class="mb-3"
                        />
                    </div>

                    <div class="grid grid-cols-1 gap-4 px-5 pb-3">
                        <Input
                                id="txtLocation"
                                v-model="location"
                                :label="'*'+$t('new_ad_location')"
                                :error="form.errors().has('location')"
                                :message="form.errors().get('location')"
                        />
                    </div>

                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Input
                                id="txtPrice"
                                v-model="price"
                                :label="$t('price')"
                                type="texts"
                                :placeholder="$t('call_for_price')"
                                @input="priceChanged"
                                @blur="priceToThousand"
                                wrapper-class="mb-3"
                        />
                        <Select
                                id="txtCurrency"
                                v-model="currency.selected"
                                :options="currency.options"
                                @input="currencyChanged"
                                :label="$t('currency')"
                                wrapper-class="mb-3"
                        />
                    </div>

                    <div
                            class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-2 gap-4 px-5"
                    >
                        <Select
                                id="field-ad-type"
                                v-model="adtype.selected"
                                :options="adtype.options"
                                label="Advertisement Type"
                                @input="updateAdType"
                                wrapper-class=" mb-3"
                        />
                        <Select
                                id="field-sales-rep"
                                v-model="salesrep.selected"
                                :options="salesrep.options"
                                :label="$t('sales_rep')"
                                @input="updateSalesRep"
                                wrapper-class=" mb-3"
                        />
                    </div>

                    <div class="grid grid-cols-1 gap-4 px-5">
                        <Input
                                id="txtDescription"
                                v-model="payload.description"
                                :label="$t('description')"
                        />
                    </div>
                </div>
                <div class="bg-white mb-10 pb-10">
                    <h1 class="form-title">{{$t('technical_information')}}</h1>
                    <div class="third-accord">
                        <accordion>
                            <div v-for="detail in payload.details" class="mb-3">
                                <accordion-item
                                        trigger-class="bg-black p-2"
                                        content-class="grid grid-cols-2 gap-4 border-1 border border-black-100 p-2"
                                >
                                    <template slot="accordion-trigger">
                                        <h3 class="text-xl font-medium font-headline text-white">
                                            {{ !detail.text_translation ? detail.category : $t(detail.text_translation) }}
                                        </h3>
                                    </template>

                                    <template
                                            slot="accordion-content"
                                            v-for="ad_detail in detail.ad_details"
                                    >
                                        <div v-if="ad_detail.type == 'date'" v-bind:key="ad_detail.label">
                                            <Input
                                                    type="date"
                                                    :label="!ad_detail.text_translation ? ad_detail.label : $t(ad_detail.text_translation) "
                                                    wrapper-class="field-wrapper mt-3 "
                                                    :value="ad_detail.value"
                                                    v-model="ad_detail.value"
                                            />
                                        </div>
                                        <div v-else-if="ad_detail.type == 'select'"
                                             v-bind:key="ad_detail.label">
                                            <Select
                                                    :id="'txt-' + ad_detail.label"
                                                    v-model="ad_detail.value"
                                                    :options="ad_detail.options"
                                                    :label="!ad_detail.text_translation ? ad_detail.label : $t(ad_detail.text_translation)"
                                                    wrapper-class="field-wrapper mt-3 "
                                            />
                                        </div>


                                        <div v-else v-bind:key="ad_detail.label">
                                            <Input
                                                    :label="!ad_detail.text_translation ? ad_detail.label : $t(ad_detail.text_translation)"
                                                    wrapper-class="field-wrapper mt-3 "
                                                    :value="ad_detail.value"
                                                    v-model="ad_detail.value"
                                            />
                                        </div>
                                    </template>
                                </accordion-item>
                            </div>
                        </accordion>
                    </div>
                    <div class="w-full flex justify-center my-5 gap-4">
                        <button-blue :handleClick="previousForm">{{$t('back')}}</button-blue>
                        <button-blue :handleClick="nextForm">{{$t('continue')}}</button-blue>
                    </div>
                </div>
            </form>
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
                            <span class="text-white font-bold">2</span>
                        </div>
                        <div class="line w-0.5 bg-gray-300 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('basic_information')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="relative mr-5 w-6 pb-10">
                        <div class="bg-gray-300 flex items-center w-6 h-6 justify-center mr-5 z-10">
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
                        <div class="bg-gray-300 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <span class="text-white font-bold">5</span>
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
                    <ProgressBar :progress="60"/>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import Star from "../../components/Svg/Star.vue";
    import Agriculture from "../../components/Svg/Agriculture.vue";
    import Construction from "../../components/Svg/Construction.vue";
    import Transport from "../../components/Svg/Transport.vue";
    import Material from "../../components/Svg/Material.vue";
    import EdgeLast from "../../components/Svg/EdgeLast.vue";
    import Check from "../../components/Svg/Check.vue";
    import ProgressBar from "../../components/ProgressBar.vue";
    import Select from "../../components/Fields/Select.vue";
    import Input from "../../components/Fields/Input";
    import Accordion from "../../components/Accordion/Accordion.vue";
    import AccordionItem from "../../components/Accordion/AccordionItem.vue";
    import ChevronRight from "../../components/Svg/ChevronRight.vue";
    import form from "vuejs-form";

    import {mapGetters} from "vuex";

    export default {
        middleware: "auth",
        data() {
            return {
                price: "",
                brand: "",
                model: "",
                year: "",
                location: "",
                form: form({
                    brand: "",
                    model: "",
                    year: "",
                    location: "",
                })
                    .rules({
                        brand: "required",
                        model: "required",
                        year: "required",
                        location: "required",
                    })
                    .messages({
                        "brand.required": "Mærke/Brand is required",
                        "model.required": "Model is required",
                        "year.required": "Prod år/Build Year is required",
                        "location.required": "Placering/Location is required",
                    }),
                payload: {},
                currency: {
                    selected: "",
                    options: [],
                },
                condition: {
                    selected: "",
                    options: [
                        {id: 0, value: "Used"},
                        {id: 1, value: "Good"},
                        {id: 2, value: "Like new"},
                        {id: 3, value: "Brand new"},
                    ],
                },
                adtype: {
                    selected: "Leje/Rental",
                    options: [
                        {id: 0, value: "Leje/Rental"},
                        {id: 1, value: "Leasing/Leasing"},
                        {id: 2, value: "Salg/Sale"},
                    ],
                },
                salesrep: {
                    selected: "",
                    options: [],
                },
            };
        },
        components: {
            Input,
            Check,
            Transport,
            Construction,
            Agriculture,
            Material,
            EdgeLast,
            ButtonBlue,
            Select,
            Star,
            ProgressBar,
            Accordion,
            AccordionItem,
            ChevronRight,
        },
        methods: {
            async updateAdType(e) {
                let id = this.adtype.options.find((x) => x.value === e).id;
                this.payload.ad_type = id;
                this.adtype.selected = e;
            },
            async loadSalesRep() {
                await axios
                    .post("/api/salesrepsdd", {})
                    .then((response) => {
                        if (response.data.success) {
                            this.salesrep.options = response.data.result;
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            async updateSalesRep(event) {
                let id = this.salesrep.options.find((x) => x.value === event).id;
                this.payload.sales_rep_id = id;
                this.salesrep.selected = event;
            },
            async nextForm() {
                this.form.brand = this.brand;
                this.form.model = this.model;
                this.form.year = this.year;
                this.form.location = this.location;

                if (!this.form.validate().errors().any()) {
                    this.payload.brand = this.form.brand;
                    this.payload.model = this.form.model;
                    this.payload.year = this.form.year;
                    this.payload.location = this.form.location;
                    await this.$store.dispatch(
                        "advertisement/updateAdvertisement",
                        this.payload
                    );
                    this.$router.push({name: "dealer.fourthAdForm"});
                } else {
                    window.scrollTo(0, 0);
                }
            },
            priceChanged(e) {
                if (
                    e !== "" ||
                    e !== "Call for price" ||
                    e !== undefined ||
                    e !== 0 ||
                    e !== "0" ||
                    e !== null
                ) {
                    this.payload.price = e;
                } else {
                    this.payload.price = 0;
                }
            },
            priceToThousand(e) {
                this.price = this.thousandSeprator(this.price);
            },
            thousandSeprator(amount) {
                if (
                    amount !== "" ||
                    amount !== "Call for price" ||
                    amount !== undefined ||
                    amount !== 0 ||
                    amount !== "0" ||
                    amount !== null
                ) {
                    return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                } else {
                    return amount;
                }
            },
            async loadCurrencies() {
                await axios
                    .post("/api/currencies")
                    .then((response) => {
                        if (response.data.success) {
                            this.currency.options = response.data.result;
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            async currencyChanged(e) {
                this.currency.selected = e;
                this.payload.currency_id = this.currency.options.find(
                    (item) => item.value === e
                ).id;
            },
            async conditionChanged(e) {
                this.condition.selected = e;
                this.payload.condition = this.condition.selected;
            },
            previousForm() {
                this.$router.push({name: "dealer.secondAdForm"});
            },
        },
        computed: {
            ...mapGetters({
                advertisementPayload: "advertisement/payload",
                user: "auth/user",
            }),

            yrsOptions() {
                const yrNow = new Date().getFullYear();
                let yrs = [];
                for (let i = 1930; i <= yrNow; i++) {
                    yrs.push({value: i.toString()});
                }

                return yrs.reverse();
            },
        },
        async mounted() {
            this.payload = this.advertisementPayload;
            this.form.brand = this.advertisementPayload.brand;
            this.brand = this.advertisementPayload.brand;
            this.form.model = this.advertisementPayload.model;
            this.model = this.advertisementPayload.model;
            this.form.location = this.advertisementPayload.location;
            this.location = this.advertisementPayload.location;
            this.form.year = this.advertisementPayload.year;
            this.year = this.advertisementPayload.year;
            this.price = this.advertisementPayload.price;
            this.form.location = this.advertisementPayload.location;
            this.location = this.advertisementPayload.location;
            this.condition.selected = this.advertisementPayload.condition;
            if (this.advertisementPayload.ad_type !== "" && this.advertisementPayload.ad_type !== null) {
                this.adtype.selected = this.adtype.options.find((x) => x.id === this.advertisementPayload.ad_type).value;
            }

            await this.loadCurrencies();

            await this.loadSalesRep();
            if (this.advertisementPayload.sales_rep_id !== "" && this.advertisementPayload.sales_rep_id !== null) {
                this.salesrep.selected = this.salesrep.options.find((x) => x.id === this.advertisementPayload.sales_rep_id).value;
            }

            this.currency.selected =
                this.payload.currency_id === 0
                    ? this.user.country.currency.code
                    : this.currency.options.find(
                    (item) => item.id === this.payload.currency_id
                    ).value;
            await this.$store.dispatch("global/setLoading", false);
        },
    };
</script>
<style>
    .third-accord svg {
        @apply text-white;
    }
</style>
<style lang="scss" scoped>
    .third-accord {
        @apply grid grid-cols-1 gap-4 px-5;
    }
</style>
