<template>
    <div class="grid grid-cols-1 bg-white p-4">
        <div class="flex flex-wrap pb-10">
            <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-0">
                <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-white">
                    <div class="p-3 rounded-full bg-gray-300 bg-opacity-75">
                        <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                        >
                            <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"
                            />
                        </svg>
                    </div>

                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">{{dashboard.total_ads}}</h4>
                        <div class="text-gray-500">{{$t('user_total_ads')}}</div>
                    </div>
                </div>
            </div>

            <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-0">
                <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-white">
                    <div class="p-3 rounded-full bg-gray-300 bg-opacity-75">
                        <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                        >
                            <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                            <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                        </svg>
                    </div>

                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">{{dashboard.total_views}}</h4>
                        <div class="text-gray-500">{{$t('user_total_views')}}</div>
                    </div>
                </div>
            </div>

            <div class="w-full mt-6 px-6 sm:w-1/2 xl:w-1/3 xl:mt-0">
                <div class="flex items-center px-5 py-6 shadow-sm rounded-md bg-white">
                    <div class="p-3 rounded-full bg-gray-300 bg-opacity-75">
                        <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                        >
                            <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"
                            />
                        </svg>
                    </div>

                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">{{dashboard.total_inquiries}}</h4>
                        <div class="text-gray-500">{{$t('user_total_inquiries')}}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-3">
            <div class="col-span-1 flex w-full items-end">
                <Input
                        :key-enter="search"
                        v-model="form_data.search"
                        type="text"
                        wrapper-class="w-full"
                        id="txtSearch"
                        :label="$t('user_search')"
                />
                <div class="flex ml-3 h-full buttons-user-dashboard">
                    <button-black :handle-click="search">
                        {{$t('user_search2')}}
                    </button-black>
                </div>
            </div>
            <div class="col-span-1 flex justify-end items-end w-full buttons-user-dashboard">

                <button-blue  to="/advertisement/first-ad-form" extra-css="h-full flex items-center">
                    {{$t('user_create_advertisement')}}
                </button-blue>
            </div>
        </div>

        <table-list
                :enable-select="false"
                :columns="columns"
                :data="data"
                :actions="actions"
                :pagination-links="links"
                @paginationClick="getLink"
        >
        </table-list>

        <plain-modal :showing="deleteModal" @close="deleteModal = false">
            <!--body-->
            <div class="text-center p-5 flex-auto justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 -m-1 flex items-center text-red-500 mx-auto"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 flex items-center text-red-500 mx-auto"
                     viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                          d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                          clip-rule="evenodd"/>
                </svg>
                <h2 class="text-xl font-bold py-4 ">Are you sure?</h2>
                <p class="text-sm text-gray-500 px-8">Do you really want to remove this advertisement?</p>
            </div>
            <!--footer-->
            <div class="p-3  mt-2 text-center space-x-4 md:block">
                <button @click="deleteModal = !deleteModal" class="mb-2 md:mb-0 bg-white px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-gray-600 rounded-full hover:shadow-lg hover:bg-gray-100">
                    Cancel
                </button>
                <button @click="removeAd" class="mb-2 md:mb-0 bg-red-500 border border-red-500 px-5 py-2 text-sm shadow-sm font-medium tracking-wider text-white rounded-full hover:shadow-lg hover:bg-red-600">
                    Delete
                </button>
            </div>
        </plain-modal>
    </div>
</template>

<script>
    import TableList from "../../components/Table/TableList";
    import ButtonBlue from "../../components/Button/ButtonBlue";
    import ButtonBlack from "../../components/Button/ButtonBlack";
    import ButtonRed from "../../components/Button/ButtonRed";
    import Pagination from "../../components/Pagination";
    import Input from "../../components/Fields/Input";
    import PlainModal from "../../components/Modal/PlainModal";

    export default {
        name: "ActiveAds",
        components: {
            PlainModal,
            Input,
            Pagination,
            ButtonRed,
            ButtonBlue,
            ButtonBlack,
            TableList,
        },
        data() {
            return {
                name: "",
                dashboard: [],
                columns: [
                    {
                        text: this.$t('active_ads_advertisement'),
                        text_translation:"active_ads_advertisement",
                        render: (row, index) => {
                            return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10"
                                            src="${row.image_preview}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-blue-500">
                                            <a href="/vehicle/catalog/${row.user.slug}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank">${row.brand.name}</a>
                                        </div>
                                        <div class="text-sm leading-5 text-gray-500">${row.model}</div>
                                    </div>
                                </div>`;
                        },
                    },
                    {name: "category.name", text: this.$t('active_ads_category'),text_translation:"active_ads_category",},
                    {name: "subcategory.name", text: this.$t('active_ads_subcategory'),text_translation:"active_ads_subcategory",},
                    {name: "year", text: this.$t('active_ads_year'),text_translation:"active_ads_year",},
                    {name: "refnr", text: this.$t('active_ads_refnr'),text_translation:"active_ads_refnr",},
                    {name: "original_price", text: this.$t('active_ads_price'),text_translation:"active_ads_price",},
                    {
                        text: this.$t('active_ads_status'),
                        text_translation:"active_ads_status",
                        render: (row, index) => {
                            if (row.active) {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>`;
                            } else {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Disabled</span>`;
                            }
                        },
                    },
                    {name: "view", text: this.$t('active_ads_views'),text_translation:"active_ads_views",},
                    {name: "contacted", text: this.$t('active_ads_inquiries'),text_translation:"active_ads_inquiries",},
                ],
                data: [],
                actions: [
                    {
                        text: "Remove",
                        text_translation:'remove',
                        class: "text-sm leading-5 text-red-500 hover:text-indigo-900 mr-2",
                        action: (row, index) => {
                            //take action
                            this.confirmRemoveAd(row);
                        },
                    },
                    {
                        render: (row, index) => {
                            //take action
                            return `<a href="/vehicle/catalog/${row.user.slug}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank" class="text-sm leading-5 text-blue-500 hover:text-indigo-900 mb-2"> ${this.$t('view')}</a>`;
                        },
                    },
                    {
                        text: "Boost",
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.boostAd(row);
                        },
                    },
                    {
                        text: "Edit",
                        text_translation:"edit",
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.editAd(row.id);
                        },
                    },
                ],
                links: [],
                form_data: {
                    search: "",
                    count: 10,
                    filter: {
                        category: "",
                        brand: "",
                        currency_id: "",
                        subcategory: "",
                        active: true,
                    },
                },
                deleteModal: false,
                removeAdId:null
            };
        },
        async mounted() {
            await this.getTotals();
            await this.getActiveAds();
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async boostAd(data) {
                if (data.for_boost == 1) {
                    this.$store.dispatch("global/setLoading", true);
                    await axios
                        .post("/api/dealer/ads/boost", {advertisement_id: data.id})
                        .then((response) => {
                            if (response.data.success) {
                                this.$router.push({name: "dealer.boostFormList"});
                            } else {
                                console.log(response.data.message);
                            }
                        })
                        .catch((e) => {
                            console.log(e);
                        });
                    this.$store.dispatch("global/setLoading", false);
                } else {
                    this.$toast.open({
                        message:
                            "<h2>Unable to boost Ad</h2> <p>Please pay the Ad first</p> ",
                        type: "error",
                        position: "top-right",
                    });
                }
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
                            category: "Registration",
                            ad_details: [
                                {
                                    label: "Indregistreret/Registered",
                                    value: "",
                                    type: "date",
                                },
                                {
                                    label: "Sidst synet/Last Sight",
                                    value: "",
                                    type: "date",
                                },
                                {
                                    label: "Stel nr/Chassis Number",
                                    value: "",
                                },
                                {
                                    label: "Indregistreringsnummer/Registration Number",
                                    value: "",
                                },
                                {
                                    label: "Ref. nr./Ref. number Eller Object id",
                                    value: "",
                                },
                                {
                                    label: "Tidligere skadet/Previous injury",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                            ],
                        },
                        {
                            category: "Structural information",
                            ad_details: [
                                {
                                    label: "Egenvægt/Tara weight",
                                    value: "",
                                },
                                {
                                    label: "Lasteeevne/Load capacity",
                                    value: "",
                                },
                                {
                                    label: "Total vægt/Max. Weight",
                                    value: "",
                                },
                                {
                                    label: "Akselafstand/Wheelbase",
                                    value: "",
                                },
                                {
                                    label: "Akseltryk/Shaft pressure",
                                    value: "",
                                },
                                {
                                    label: "Boogie",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                                {
                                    label: "TRIDEC Styring",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                                {
                                    label: "Alufælge",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                                {
                                    label: "Reservehjul",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                                {
                                    label: "Anhængertræk",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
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
                                    type: "select",
                                    options: [
                                        {id: 0, value: "Manual"},
                                        {id: 1, value: "Automatic"},
                                    ],
                                },
                                {
                                    label: "Gearbox",
                                    value: "",
                                },
                                {
                                    label: "Eurotype/Euro norm",
                                    value: "",
                                    type: "select",
                                    options: [
                                        {id: 1, value: "Euro 1"},
                                        {id: 2, value: "Euro 2"},
                                        {id: 3, value: "Euro 3"},
                                        {id: 4, value: "Euro 4"},
                                        {id: 5, value: "Euro 5"},
                                        {id: 6, value: "Euro 6"},
                                    ],
                                },
                                {
                                    label: "Number of tanks",
                                    value: "",
                                },
                                {
                                    label: "Size of tanks",
                                    value: "",
                                },
                                {
                                    label: "Fuel type",
                                    value: "",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "Diesel"},
                                        {id: 1, value: "Petrol"},
                                        {id: 2, value: "LPG (gas)"},
                                        {id: 3, value: "el"},
                                    ],
                                },
                                {
                                    label: "Ad-blue",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                                {
                                    label: "Retarder",
                                    value: "None",
                                    type: "select",
                                    options: [
                                        {id: 0, value: "None"},
                                        {id: 1, value: "Yes"},
                                    ],
                                },
                            ],
                        },
                        {
                            category: "Cabin",
                            ad_details: [
                                {
                                    label: "Type of cabin",
                                    value: "",
                                },
                                {
                                    label: "Accessories",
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
                    condition: "",
                    location: "",
                    ad_type: "",
                    sales_rep_id: "",
                    current_route: "dashboard.index",
                    maincategory:"",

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
                            selectedPayload.paid = response.data.result.paid;
                            selectedPayload.auto = response.data.result.auto;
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
                            selectedPayload.stateImages = response.data.result.images.map(
                                (x) => x.image_url
                            );

                            selectedPayload.condition = response.data.result.condition;
                            selectedPayload.location = response.data.result.location;
                            selectedPayload.ad_type = response.data.result.ad_type;
                            selectedPayload.sales_rep_id = response.data.result.sales_rep !== null ? response.data.result.sales_rep.id : null;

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
            async getTotals(url = "") {
                await axios
                    .post(url === "" ? "/api/dealer/ads/totals" : url, this.form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.dashboard = response.data.result[0];
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });

                this.$store.dispatch("global/setLoading", false);
            },
            async getActiveAds(url = "") {
                await axios
                    .post(url === "" ? "/api/dealer/ads" : url, this.form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.data = response.data.result.data;
                            this.links = response.data.result.links;
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });

                this.$store.dispatch("global/setLoading", false);
            },
            async getLink(e) {
                await this.getActiveAds(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getActiveAds();
            },
            confirmRemoveAd(item){
                this.removeAdId = item.id;
                this.deleteModal = true;
            },
            async removeAd(){
                await this.$store.dispatch('global/setLoading', true);
                await axios.delete('/api/dealer/ads/'+this.removeAdId).then(async response =>{
                    if(response.data.success){
                        this.$toast.open({
                            message: `<h2>Success!</h2> <p>${response.data.message}</p>`,
                            type: "success",
                            position: "top-right",
                        });
                        await this.getActiveAds();
                        this.deleteModal = false;
                    }else{
                        this.$toast.open({
                            message: `<h2>Error!</h2> <p>${response.data.message}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    }
                }).catch(e =>{
                    this.$toast.open({
                        message: `<h2>Error!</h2> <p>${e}</p>`,
                        type: "error",
                        position: "top-right",
                    });
                });
                this.removeSalesRepModal = false;
                await this.$store.dispatch('global/setLoading', false);
            }
        },
        watch:{
            data : function(newVal, oldVal){
                this.mainctegory = newVal[0].category.main_category
                    .toLowerCase()
                    .replace(/ /g,'-')
                    .replace(/[^\w-]+/g,'');
            }
        }
    };
</script>

<style scoped>
</style>

<style lang="scss">
    .buttons-user-dashboard{
        @apply pt-[1.4rem]
    }
</style>
