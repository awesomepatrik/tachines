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
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"
                            />
                        </svg>
                    </div>

                    <div class="mx-5">
                        <h4 class="text-2xl font-semibold text-gray-700">
                            {{ dashboard.total_ads }}
                        </h4>
                        <div class="text-gray-500">Total Ads</div>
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
                        <h4 class="text-2xl font-semibold text-gray-700">
                            {{ dashboard.total_views }}
                        </h4>
                        <div class="text-gray-500">Total Views</div>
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
                        <h4 class="text-2xl font-semibold text-gray-700">
                            {{ dashboard.total_inquiries }}
                        </h4>
                        <div class="text-gray-500">Total Inquiries</div>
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
                <button-blue to="/advertisement/first-ad-form" extra-css="h-full flex items-center">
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
    </div>
</template>

<script>
    import TableList from "../../components/Table/TableList";
    import ButtonBlue from "../../components/Button/ButtonBlue";
    import ButtonBlack from "../../components/Button/ButtonBlack";
    import ButtonRed from "../../components/Button/ButtonRed";
    import Pagination from "../../components/Pagination";
    import Input from "../../components/Fields/Input";

    export default {
        name: "CreatedAds",
        components: {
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
                        text: "Advertisement",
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
                    {name: "category.name", text: "Category"},
                    {name: "subcategory.name", text: "Sub Category"},
                    {name: "year", text: "Year"},
                    {name: "refnr", text: "Refnr"},
                    {name: "original_price", text: "Price"},
                    {
                        text: "Payment Status",
                        render: (row, index) => {
                            if (row.ads_status == "Paid") {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">${row.ads_status}</span>`;
                            } else if (row.ads_status == "Unpaid") {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">${row.ads_status}</span>`;
                            } else {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">${row.ads_status}</span>`;
                            }
                        },
                    },
                    {name: "view", text: "Views"},
                    {name: "contacted", text: "Inquiries"},
                ],
                data: [],
                actions: [
                    {
                        render: (row, index) => {
                            //take action
                            return `<a href="/vehicle/catalog/${row.user.slug}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank" class="text-sm leading-5 text-blue-500 hover:text-indigo-900 mb-2"> View</a>`;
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
                        created: true,
                    },
                },
            };
        },
        async mounted() {
            await this.getTotals();
            await this.getCreatedAds();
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
                    current_route: "dealer.CreatedAds",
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
            async getCreatedAds(url = "") {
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
                await this.getCreatedAds(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getCreatedAds();
            },
        },
    };
</script>

<style scoped>
</style>