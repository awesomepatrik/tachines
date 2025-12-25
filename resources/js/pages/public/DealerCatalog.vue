<template>
    <div>
        <div class="">
            <div class="col-span-2 bg-white">
                <tabs :default-index="tabIndex">
                    <tab-menu>
                        <tab-item
                                v-for="(cat,key) in categories_data"
                                v-bind:key="cat.category_id"
                                :is-initial-load="initialLoad"
                                :disable-click="disableMainCategoryClick"
                                @selectedCategory="catClick(cat)"
                        >
                            <template v-slot:default="activeTrail">
                                <div class="w-full">
                                    <span class="absolute right-0 top-0 p-3 text-gray-600 text-xs">{{ cat.total_advertisements }}</span>
                                    <transport
                                            v-if="cat.name === 'Transport'"
                                            svg-class="mx-auto w-16 h-16 lg:w-full"
                                            :active="activeTrail.active"
                                    />
                                    <agriculture
                                            v-else-if="cat.name === 'Agriculture'"
                                            svg-class="mx-auto w-16 h-16 lg:w-full"
                                            :active="activeTrail.active"
                                    />
                                    <construction
                                            v-else-if="cat.name  === 'Construction'"
                                            svg-class="mx-auto w-16 h-16 lg:w-full"
                                            :active="activeTrail.active"
                                    />
                                    <material
                                            v-else-if="cat.name  === 'Material Handling'"
                                            svg-class="mx-auto w-16 h-16 lg:w-full"
                                            :active="activeTrail.active"
                                    />
                                    <transport
                                            v-else
                                            svg-class="mx-auto w-16 h-16 lg:w-full"
                                            :active="activeTrail.active"
                                    />

                                    <p
                                            :class="{ 'text-gray-500': !activeTrail.active }"
                                            class="block text-center p-2 break-words"
                                    >{{catName(cat.name) }}</p
                                    >
                                </div>
                            </template>
                        </tab-item>
                    </tab-menu>

                    <tab-content v-for="cat in categories_data" v-bind:key="cat.name">
                        <bread-crumbs-wrapper>
                            <bread-crumbs-trail-category
                                    v-for="(item,index) in categoryHierarchy" :key="index"
                                    :category="item"
                                    :text="item.name"
                                    @getCategory="showCategoryBreadCrumb"
                            />
                        </bread-crumbs-wrapper>

                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mt-5">
                            <Select
                                    :id="'field-category-' + cat.category_id"
                                    v-model="ts_category.selected"
                                    :options="ts_category.options"
                                    v-on:input="ts_updateCategory"
                                    :disabled="initialLoad"
                                    :label="$t('subcategory_filter')+ ' - 1'"
                            />

                            <div class="col-span-1 lg:col-span-2">
                                <Select
                                        :id="'field-brand-' + cat.category_id"
                                        v-model="ts_brand.selected"
                                        :options="ts_brand.options"
                                        v-on:input="ts_updateBrand"
                                        :label="$t('brand')"
                                />
                            </div>

                            <!--<Select-->
                                    <!--:id="'field-currency-' + cat.category_id"-->
                                    <!--v-model="ts_currency.selected"-->
                                    <!--:options="ts_currency.options"-->
                                    <!--v-on:input="ts_updateCurrency"-->
                                    <!--:label="$t('currency')"-->
                                    <!--wrapper-class="w-full mr-2"-->
                            <!--/>-->

                            <div class="flex items-baseline justify-between">
                                <Input-range
                                        :id="'field-price-from-' + cat.category_id"
                                        type="texts"
                                        :label="$t('price_from')"
                                        wrapper-class="w-full"
                                        v-model="price_from"
                                        v-on:input="ts_updatePriceFrom"
                                        :range-divide-by="10"
                                        :range-start="500000"
                                        :range-end="10000000"
                                        :range-reverse="false"
                                />
                                <Input-range
                                        :id="'field-price-to-' + cat.category_id"
                                        type="texts"
                                        :label="$t('price_to')"
                                        wrapper-class="w-full ml-2"
                                        v-model="price_to"
                                        v-on:input="ts_updatePriceTo"
                                        :range-divide-by="10"
                                        :range-start="500000"
                                        :range-end="10000000"
                                        :range-reverse="false"
                                />
                            </div>

                            <Select
                                    :id="'field-category-' + cat.category_id"
                                    v-model="ts_category2.selected"
                                    :options="ts_category2.options"
                                    v-on:input="ts_updateCategory2"
                                    :disabled="disableCategory2"
                                    :label="$t('subcategory_filter')+ ' - 2'"
                            />

                            <Select
                                    :id="'field-country-' + cat.category_id"
                                    v-model="ts_country.selected"
                                    :options="ts_country.options"
                                    v-on:input="ts_updateCountry"
                                    :label="$t('country')"
                            />

                            <Select
                                    :id="'field-adverttype-' + cat.category_id"
                                    wrapper-class="w-full mr-2"
                                    :label="$t('advertisement_type')"
                                    v-model="adtype.selected"
                                    :options="adtype.options"
                                    @input="updateAdType"
                            />

                            <div class="flex items-baseline justify-between mt-0 -pt-2">
                                <Input-range
                                        :id="'field-mileage-from-' + cat.category_id"
                                        :label="$t('mileage_from')"
                                        wrapper-class="w-full"
                                        v-model="mileage_from"
                                        v-on:input="ts_updateMileageFrom"
                                        :range-divide-by="10"
                                        :range-start="100000"
                                        :range-end="10000000"
                                        :range-reverse="false"
                                        range-format='$1,$2'
                                />
                                <Input-range
                                        :id="'field-mileage-' + cat.category_id"
                                        :label="$t('mileage_to')"
                                        wrapper-class="w-full ml-2"
                                        v-model="mileage"
                                        v-on:input="ts_updateMileage"
                                        :range-divide-by="10"
                                        :range-start="100000"
                                        :range-end="10000000"
                                        :range-reverse="false"
                                        range-format='$1,$2'

                                />
                            </div>

                            <Select
                                    :id="'field-category-' + cat.category_id"
                                    v-model="ts_category3.selected"
                                    :options="ts_category3.options"
                                    v-on:input="ts_updateCategory3"
                                    :disabled="disableCategory3"
                                    :label="$t('subcategory_filter')+' - 3'"
                            />

                            <Select :id="'field-year-' + cat.category_id"
                                    :label="$t('year_from')"
                                    wrapper-class="w-full mr-2"
                                    @input="ts_updateYear"
                                    v-model="years"
                                    :options="yrsOptions"/>

                            <Select :id="'field-year-to' + cat.category_id"
                                    :label="$t('year_to')"
                                    wrapper-class="w-full mr-2"
                                    @input="ts_updateYearTo"
                                    v-model="yearTo"
                                    :options="yrsOptions"/>

                            <div id="ads" class="flex flex-col items-baseline justify-between bg-white">
                                <div class="button-spacer"></div>
                                <button-blue extra-css="home-search-btn h-full w-full" :handle-click="reloadPage">{{$t('search_result')}}
                                    ({{ totalRecords }})
                                </button-blue>
                            </div>
                        </div>
                    </tab-content>
                </tabs>
            </div>
        </div>

        <details-container extra-css="mt-3">
            <div class="grid grid-cols-6 gap-4">
                <div class="col-span-6 lg:col-span-1 flex items-center  justify-center lg:justify-start">
                    <profile-pic :img="userPhoto"/>
                </div>

                <div class="col-span-6 lg:col-span-5  w-full ">

                    <div class="w-full mb-3">
                        <h1 class="font-bold cursor-pointer hover:underline">
                            {{ userName }}
                        </h1>
                        <p class="text-gray-800 text-sm">
                            <vue-clamp :max-lines="3">
                                {{userDescription}}
                            </vue-clamp>
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                        <div class="col-span-1 lg:col-span-5">
                            <card-specs
                                    label="Address:"
                                    :value="userAddress"
                            />
                            <card-specs
                                    label="Country:"
                                    :value="userCountry"
                            />
                            <card-specs
                                    extra-css-value="cursor-pointer"
                                    label="Email:"
                                    :value="userEmail"
                                    :href="'mailto:'+ userEmail"
                            />
                        </div>

                        <div class="col-span-1 lg:col-span-7">
                            <card-specs
                                    label="Phone:"
                                    :value="userPhone"
                                    :href="'tel:' +userPhone"
                                    :hide="hiddenPhone"
                            />

                            <div class="cursor-pointer" @click.prevent="showPhone">
                                <card-specs
                                        label="Phone:"
                                        href="#"
                                        :value="userPhone.slice(0,9) + '.... View'"
                                        :hide="hiddenViewPhone"
                                />
                            </div>
                            <card-specs
                                    label="Website:"
                                    :value="userWebsite"
                                    :href="'https://'+userWebsite"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </details-container>

        <details-container extra-css="mt-3" v-if="salesRepresentatives.length > 0">
            <h2 class="text-lg font-bold cursor-pointer hover:underline">
                Sælgere
            </h2>
            <div class="grid grid-cols-2 gap-4 mt-3">
                <div v-for="item in salesRepresentatives" class="col-span-2 lg:col-span-1 border border-black-600 flex flex-col p-3 w-full rounded-lg">
                    <div class="flex flex-col">

                        <span class="text-md-left font-bold font-headline">{{item.name}}</span>
                        <div class="flex">
                            <a :href="'tel:'+item.phone" class="text-md-left font-headline">Tlf.: {{item.phone}}</a>
                        </div>
                        <div class="flex">
                            <a :href="'tel:'+item.mobile_no" class="text-md-left font-headline">Mobil: {{item.mobile_no}}</a>
                        </div>
                        <div class="flex">
                            <a :href="'mailto:'+item.email" class="text-md-left font-headline">E-mail: {{item.email}}</a>
                        </div>
                    </div>

                    <template v-if="user">
                        <div class="flex items-end w-full h-full align-items-end justify-end pb-2" v-if="user.type === 3">
                            <a href="#" @click.prevent="confirRemoveSalesRep(item.id)">
                                <delete svg-class="w-5 h-5 mr-2"/>
                            </a>
                            <router-link :to="'/admin/salesrepresentatives/' + item.id">
                                <edit svg-class="w-5 h-5"/>
                            </router-link>
                        </div>
                    </template>

                </div>
            </div>
        </details-container>

        <div
                class="w-full mb-5"
                v-for="(i,idx) in Math.ceil(ads_data.length / 8)"
                v-bind:key="i.id"
        >
            <template>
                <div v-if="ads_data.length > 0 && idx !== 0">
                    <template v-if="bannerCenterResults.length > 0"  >
                        <img :src="bannerCenterResults[getRandomInt(0,bannerCenterResults.length-1)]" class="object-contain w-full">
                    </template>

                    <!--<template v-else>-->
                    <!--<div class="ads bg-blue-200 h-52 mb-2" ></div>-->
                    <!--</template>-->
                </div>
            </template>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 my-3">
                <advertisement-card
                        :advertisement="ad"
                        v-for="ad in ads_data.slice((i - 1) * 8, i * 8)"
                        v-bind:key="ad.id"
                        @click="viewDetails"
                        @fav="setFav"
                >
                </advertisement-card>
            </div>
        </div>

        <div class="flex justify-center items-center my-4" v-if="showLoadMore">
            <button-blue :handle-click="activateInfiniteAds" :extraCss="'text-[0.9rem]'">
                {{$t('load_more_ads')}}
            </button-blue>
        </div>

        <div class="flex justify-center pb-10" v-if="ads_data.length === 0">
            <div class="my-10" v-if="loadingAds">
                <span class="text-gray-600 text-center py-3">{{$t('loading_please_wait')}}....</span>
            </div>
            <div class="my-10" v-else>
                <span class="text-gray-600 text-center py-3">No Result</span>
            </div>
        </div>

        <template v-if="activateInfinite">
            <infinite-loading @infinite="infiniteHandler" ref="InfiniteLoading">
            <span slot="no-more">
            <div class="flex justify-center pb-10">
                <div class="my-10 pt-7">
                    <span class="text-gray-600 text-center py-3">End of results</span>
                </div>
            </div>
            </span>
                <span slot="no-results">
                <div class="flex justify-center pb-10">
                  <div class="my-10">
                    <span class="text-gray-600 text-center py-3">No result</span>
                  </div>
                </div>
            </span>
            </infinite-loading>
        </template>


        <plain-modal :showing="removeSalesRepModal" @close="removeSalesRepModal = false">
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
                <p class="text-sm text-gray-500 px-8">Do you really want to remove the sales representative?</p>
            </div>
            <!--footer-->
            <div class="p-3  mt-2 text-center space-x-4 md:block">
                <button @click="removeSalesRepModal = !removeSalesRepModal" class="mb-2 md:mb-0 bg-white px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-gray-600 rounded-full hover:shadow-lg hover:bg-gray-100">
                    Cancel
                </button>
                <button @click="removeSalesRep" class="mb-2 md:mb-0 bg-red-500 border border-red-500 px-5 py-2 text-sm shadow-sm font-medium tracking-wider text-white rounded-full hover:shadow-lg hover:bg-red-600">
                    Delete
                </button>
            </div>
        </plain-modal>

    </div>
</template>

<script>
    import InfiniteLoading from "vue-infinite-loading";
    import Navbar from "../../components/Navbar.vue";
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import ButtonBlueLight from "../../components/Button/ButtonBlueLight.vue";
    import FooterLayout from "../../components/Footer/FooterLayout.vue";
    import Container from "../../components/Container.vue";
    import ButtonBlack from "../../components/Button/ButtonBlack.vue";
    import BreadCrumbsWrapper from "../../components/BreadCrumbs/BreadCrumbsWrapper.vue";
    import BreadCrumbsTrail from "../../components/BreadCrumbs/BreadCrumbsTrail.vue";
    import Specs from "../../components/Specs.vue";
    import CardWrapper from "../../components/Card/CardWrapper.vue";
    import CardSpecs from "../../components/Card/CardSpecs.vue";
    import CardThumb from "../../components/Card/CardThumb.vue";
    import CardDefaultThumb from "../../components/Card/CardDefaultThumb.vue";
    import CardButtons from "../../components/Card/CardButtons.vue";
    import CardBody from "../../components/Card/CardBody.vue";
    import CardFooter from "../../components/Card/CardFooter.vue";
    import TabMenu from "../../components/Tabs/TabMenu.vue";
    import Tabs from "../../components/Tabs/Tabs.vue";
    import TabItem from "../../components/Tabs/TabItem.vue";
    import TabContent from "../../components/Tabs/TabContent.vue";
    import Construction from "../../components/Svg/Construction.vue";
    import Transport from "../../components/Svg/Transport.vue";
    import Agriculture from "../../components/Svg/Agriculture.vue";
    import Material from "../../components/Svg/Material.vue";
    import Select from "../../components/Fields/Select.vue";
    import Input from "../../components/Fields/Input.vue";
    import DealerPlaceholder from "../../components/Svg/DealerPlaceholder.vue";
    import ReadMore from "../../components/ReadMore.vue";
    import AdvertisementCard from "../../components/Card/AdvertisementCard";
    import Loading from 'vue-loading-overlay';
    import {mapGetters} from 'vuex'
    import 'vue-loading-overlay/dist/vue-loading.css';
    import NestedSelect from "../../components/Fields/NestedSelect";
    import DetailsContainer from "../../components/Container/Details";
    import ProfilePic from "../../components/ProfilePic";
    import VueClamp from 'vue-clamp';
    import Edit from "../../components/Svg/Edit";
    import Delete from "../../components/Svg/Delete";
    import PlainModal from "../../components/Modal/PlainModal";
    import InputRange from "../../components/Fields/InputRange";
    import * as phonecodes from '../../constants/countryphonecodes'
    import BreadCrumbsTrailCategory from "../../components/BreadCrumbs/BreadCrumbsTrailCategory";

    export default {
        metaInfo() {
            return {
                title: this.userName,
                meta: [
                    {name: 'title', content: this.userName},
                    {name: 'description', content: this.userDescription},
                    {name: 'keywords', content: ''},
                    {property: 'og:title', content: this.userName},
                    {property: 'og:description', content: this.userDescription},
                    {property: 'og:image', content: this.userPhoto},
                    {property: 'og:image:url', content: this.userPhoto},
                    {property: 'og:image:secure_url', content: this.userPhoto},
                ]
            }
        },
        components: {
            BreadCrumbsTrailCategory,
            InputRange,
            PlainModal,
            Delete,
            Edit,
            ProfilePic,
            DetailsContainer,
            NestedSelect,
            AdvertisementCard,
            InfiniteLoading,
            BreadCrumbsWrapper,
            BreadCrumbsTrail,
            Navbar,
            Container,
            Construction,
            FooterLayout,
            ButtonBlack,
            ButtonBlue,
            ButtonBlueLight,
            Specs,
            CardWrapper,
            CardBody,
            CardFooter,
            CardSpecs,
            CardThumb,
            CardDefaultThumb,
            CardButtons,
            Tabs,
            TabItem,
            TabMenu,
            TabContent,
            Transport,
            Agriculture,
            Material,
            Select,
            Input,
            DealerPlaceholder,
            ReadMore,
            Loading,
            VueClamp
        },
        data() {
            return {
                selected: null,
                mileage_from: 0,
                mileage: 0,
                price_from:0,
                price_to: '0',
                years: '1930',
                page: 2,
                yearTo: new Date().getFullYear().toString(),
                currency: null,
                ads_data: [],
                categories_data: [],
                ts_subcategories_data: [],
                ts_subcategory: {
                    selected: 'All',
                    options: [],
                },
                ts_category2: {
                    selected: 'All',
                    options: [],
                },
                ts_category3: {
                    selected: 'All',
                    options: [],
                },
                ts_countries_data: [],
                ts_country: {
                    selected: 'All',
                    options: [],
                },
                ts_categories_data: [],
                ts_category: {
                    selected: 'All',
                    options: [],
                },
                ts_brands_data: [],
                ts_brand: {
                    selected: 'All',
                    options: [],
                },
                ts_currency: {
                    selected: 'DKK',
                    options: [],
                },
                total_records: 0,
                form_data: {
                    filter: {
                        count: 16,
                        offset: 0,
                        "search-input": {
                            category_id: "",
                            country_id: "",
                            year_from: "1930",
                            year_to: new Date().getFullYear(),
                            brand_id: "",
                            structure: "",
                            mileage: "",
                            mileage_from: "",
                            advert_type: "",
                            price_from: "0",
                            price_to: "0",
                            parent: false,
                            parent_id:0
                        },
                        search: "",
                        currency: "",
                        userID: "",
                        slug: this.$route.params.slug
                    },
                },
                dealer:null,
                showLoadMore: true,
                nextPage: null,
                activateInfinite:false,
                adtype: {
                    selected: "All",
                    options: [
                        {id: 3, value: "All"},
                        {id: 0, value: "Sale"},
                        {id: 1, value: "Rent"},
                    ],
                },
                initialLoad:true,
                tabIndex:0,
                banner:null,
                removeSalesRepModal:false,
                selectedSalesRepId:null,
                hiddenPhone:true,
                hiddenViewPhone:false,
                categoryHierarchy:[],
                categoryLevels:[],
                disableCategory2:true,
                disableCategory3:true,
                loadingAds:true,
                disableMainCategoryClick:false,
                bannerCenterResults:[]
            }
        },
        async beforeRouteEnter(to, from, next) {
            next((vm) => vm.loadData(to));
        },
        async beforeRouteUpdate(to, from, next){
            if(!this.disableMainCategoryClick){
                this.disableMainCategoryClick = true;
                await this.loadData(to);
            }
            next();
        },
        created() {
            if (this.$refs.InfiniteLoading) {
                this.$refs.InfiniteLoading.stateChanger.reset();
            }
        },
        methods: {
            resetInputs(){
                this.form_data.filter["search-input"].category_id = "";
                this.form_data.filter["search-input"].country_id = "";
                this.form_data.filter["search-input"].year_from = "1930";
                this.form_data.filter["search-input"].year_to =  new Date().getFullYear();
                this.form_data.filter["search-input"].brand_id = "";
                this.form_data.filter["search-input"].structure = "";
                this.form_data.filter["search-input"].mileage = "";
                this.form_data.filter["search-input"].mileage_from = "";
                this.form_data.filter["search-input"].advert_type = "";
                this.form_data.filter["search-input"].price_from = "0";
                this.form_data.filter["search-input"].price_to = "0";
                this.form_data.filter["search-input"].price_from = "";
                this.form_data.filter["search-input"].parent = false;
                this.form_data.filter["search-input"].parent_id = 0;
                this.form_data.filter.search = "";
                this.form_data.filter.currency = "DKK";

                this.showLoadMore = true;
                this.activateInfinite = false;
                this.page = 2;

                if (this.$refs.InfiniteLoading) {
                    this.$refs.InfiniteLoading.stateChanger.reset();
                }
            },
            async loadData(to){
                // this.$store.dispatch('global/setLoading', true);
                this.resetInputs();v
                this.form_data.filter.userID = this.user === null ? "" : this.user.id;

                this.initialLoad = false;
                this.nextPage = null;
                this.ads_data = [];

                await this.initializeParameters(to);
                await this.loadAds();
                await this.bindSelections(to);

                await this.getDealerInfo();
                this.disableMainCategoryClick = false;
                this.$store.dispatch('global/setLoading', false);
            },
            async updateAdType(e) {
                let id = this.adtype.options.find((x) => x.value === e).id;
                this.form_data.filter['search-input'].advert_type = id == 3 ? "" : id;
                this.adtype.selected = e;
                await this.searchInputs();
            },
            async initializeParameters(to){
                let categoryId= null;

                if(to.query.search){
                    this.disableCategory2 = true;
                    this.disableCategory3 = true;
                    this.form_data.filter.search = to.query.search;
                }

                await this.groupAds();

                if (to.params.maincategory === undefined && to.query.search){
                    this.tabIndex = 0;
                    this.initialLoad = true;
                }else if(to.params.maincategory === undefined ){
                    categoryId = this.categories_data.find(x => x.slug === 'transport').id;
                    this.tabIndex = this.categories_data.findIndex(x => x.slug === 'transport');
                }else{
                    categoryId = this.categories_data.find(x => x.slug === to.params.maincategory).id;
                    this.tabIndex = this.categories_data.findIndex(x => x.slug === to.params.maincategory);
                }
                this.form_data.filter["search-input"].parent_id = categoryId;

                if(to.query.category_id){
                    this.form_data.filter["search-input"].category_id = to.query.category_id;
                }else{
                    this.form_data.filter["search-input"].category_id = categoryId;
                }

                if(to.query.brand_id){
                    this.form_data.filter["search-input"].brand_id = to.query.brand_id;
                }

                if(to.query.country && to.query.country !== 'All'){
                    this.ts_country.selected = to.query.country;
                    this.form_data.filter["search-input"].country_id = this.ts_country.options.find(x => x.value === to.query.country).id;
                }

                if(to.query.ad_type && to.query.ad_type !== 'All'){
                    this.adtype.selected = to.query.ad_type;
                    this.form_data.filter["search-input"].advert_type = this.adtype.options.find(x => x.value === to.query.ad_type).id;
                }
                if(to.query.currency ){
                    this.ts_currency.selected = to.query.currency;
                    this.form_data.filter.currency = to.query.currency;
                }
                if(to.query.year_from){
                    this.years = to.query.year_from.toString();
                    this.form_data.filter["search-input"].year_from = to.query.year_from
                }
                if(to.query.year_to){
                    this.yearTo = to.query.year_to.toString();
                    this.form_data.filter["search-input"].year_to = to.query.year_to
                }
                if(to.query.mileage_from){
                    this.mileage_from = to.query.mileage_from.toString();
                    this.form_data.filter["search-input"].mileage_from = to.query.mileage_from
                }
                if(to.query.mileage_to){
                    this.mileage = to.query.mileage_to.toString();
                    this.form_data.filter["search-input"].mileage = to.query.mileage_to
                }
                if(to.query.price_from){
                    this.price_from = to.query.price_from.toString();
                    this.form_data.filter["search-input"].price_from = to.query.price_from
                }
                if(to.query.price_to){
                    this.price_to = to.query.price_to.toString();
                    this.form_data.filter["search-input"].price_to = to.query.price_to
                }
            },
            async bindSelections(to){

                this.ts_category.options = this.categoryLevels.categories1;

                if(to.query.category && to.query.category !== 'All'){
                    this.form_data.filter["search-input"].parent = false;
                    this.disableCategory2 = false;
                    this.disableCategory3 = true;
                    this.ts_category2.options = this.categoryLevels.categories2;
                    this.ts_category.selected = this.ts_category.options.find(x => x.name === to.query.category).value;
                }else{
                    if(to.query.search)
                        this.ts_category.selected = to.query.category;
                    else
                        this.ts_category.selected = 'All';
                }

                if(to.query.category2 && to.query.category2 !== 'All') {
                    this.disableCategory3 = false;
                    this.ts_category3.options = this.categoryLevels.categories3;
                    this.ts_category2.selected = this.ts_category2.options.find(x => x.name === to.query.category2).value;
                }else{
                    if(to.query.search)
                        this.ts_category2.selected = to.query.category2;
                    else
                        this.ts_category2.selected = 'All';
                }

                if(to.query.category3 && to.query.category3 !== 'All') {
                    this.ts_category3.selected = this.ts_category3.options.find(x => x.name === to.query.category3).value;
                }else{
                    if(to.query.search)
                        this.ts_category3.selected = to.query.category3;
                    else
                        this.ts_category3.selected = 'All';
                }

                if(to.query.brand && to.query.brand !== 'All'){
                    this.ts_brand.selected = this.ts_brand.options.find(x => x.name === to.query.brand).value;
                    this.form_data.filter["search-input"].brand_id = this.ts_brand.options.find(x => x.name === to.query.brand).id;
                }
                // if(to.query.structure && to.query.structure !== 'All'){
                //     this.ts_subcategory.selected = this.ts_subcategory.options.find(x => x.name === to.query.structure).value;
                //     this.form_data.filter["search-input"].structure = this.ts_subcategory.options.find(x => x.name === to.query.structure).id;
                // }
            },
            async searchInputs() {
                await this.$store.dispatch('global/setCurrentCategoryDealer',  this.form_data.filter["search-input"].category_id);
                let queries = {
                    search: this.form_data.filter.search,
                    category : this.ts_category.options.find(x => x.value === this.ts_category.selected) !== undefined ? this.ts_category.options.find(x => x.value === this.ts_category.selected).name : 'All',
                    category2 : this.ts_category2.options.find(x => x.value === this.ts_category2.selected) !== undefined ? this.ts_category2.options.find(x => x.value === this.ts_category2.selected).name : 'All',
                    category3 : this.ts_category3.options.find(x => x.value === this.ts_category3.selected) !== undefined ? this.ts_category3.options.find(x => x.value === this.ts_category3.selected).name : 'All',
                    brand: this.ts_brand.options.find(x => x.value === this.ts_brand.selected).name,
                    country: this.ts_country.selected,
                    // structure: this.ts_subcategory.options.find(x => x.value === this.ts_subcategory.selected).name,
                    ad_type: this.adtype.selected,
                    currency: this.ts_currency.selected,
                    year_from: this.form_data.filter["search-input"].year_from,
                    year_to: this.form_data.filter["search-input"].year_to,
                    price_from: this.form_data.filter["search-input"].price_from,
                    price_to: this.form_data.filter["search-input"].price_to,
                    mileage_from: this.form_data.filter["search-input"].mileage_from,
                    mileage_to: this.form_data.filter["search-input"].mileage,
                    category_id: this.form_data.filter["search-input"].category_id,
                    brand_id: this.form_data.filter["search-input"].brand_id
                };

                this.nextPage = null;
                this.ads_data = [];
                this.loadingAds = true;
                if(this.$route.params.maincategory){
                    this.$router.push({
                        name: 'dealerCatalogByCategory',
                        query: queries
                    })
                }else{
                    this.$router.push({
                        name: 'dealerCatalog',
                        query:queries
                    })
                }
            },
            async searchForAll(){

                let queries = {
                    search: this.form_data.filter.search,
                    category : "All",
                    category2 : "All",
                    category3 : "All",
                    brand: "All",
                    country: "All",
                    // structure: this.ts_subcategory.options.find(x => x.value === this.ts_subcategory.selected).name,
                    ad_type: "All",
                    currency: "DKK",
                    year_from: "1930",
                    year_to: new Date().getFullYear().toString(),
                    price_from: "",
                    price_to: 0,
                    mileage_from: "",
                    mileage_to: "",
                    category_id: "",
                    brand_id: ""
                };

                this.nextPage = null;
                this.ads_data = [];
                this.loadingAds = true;

                this.$router.push({
                    name: 'dealerCatalog',
                    query:queries
                })
            },
            async loadAds() {
                var config = {
                    method: "post",
                    url: this.nextPage === null ? '/api/ads' : this.nextPage,
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify(this.form_data),
                };
                // this.$store.dispatch('global/setLoading', true);
                this.loadMoreButtonDisplay = 'Loading .......';
                this.loadingAds = true;
                await axios(config)
                    .then((response) => {
                        if (response.data.result.data.length) {

                            this.ads_data.push(...response.data.result.data);
                            this.total_records = response.data.result.total;
                            this.nextPage = response.data.result.next_page_url;
                            this.loadMoreButtonDisplay = this.$t('load_more_ads');
                        }
                        if(response.data.result.banner && this.bannerCenterResults.includes(response.data.result.banner) === false){
                            this.bannerCenterResults.push(response.data.result.banner);
                        }
                        this.banner = response.data.result.banner;
                        this.categoryHierarchy = response.data.result.categories;
                        this.categoryLevels = response.data.result.subcategories;
                        this.ts_brand.options = response.data.result.brands;
                        // this.ts_subcategory.options = response.data.result.opbygning;
                        this.ts_country.options = response.data.result.countries;
                        this.ts_currency.options = response.data.result.currencies;
                        this.$store.dispatch('global/setLoading', false);
                    })
                    .catch((reason) => {
                        this.error = reason;
                        this.$store.dispatch('global/setLoading', false);
                    });
                this.loadingAds = false;
            },
            async infiniteHandler($state) {

                var config = {
                    method: "post",
                    url: "/api/ads?page=" + this.page,
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify(this.form_data),
                };

                await axios(config)
                    .then((response) => {
                        if (response.data.result.data.length) {
                            this.page += 1;
                            this.ads_data.push(...response.data.result.data);
                            this.total_records = response.data.result.total;

                            if(response.data.result.banner && this.bannerCenterResults.includes(response.data.result.banner) === false){
                                this.bannerCenterResults.push(response.data.result.banner);
                            }
                            $state.loaded();
                        }else{
                            $state.complete();
                        }
                    })
                    .catch((reason) => {
                        this.error = reason;

                    });
            },
            activateInfiniteAds(){
                this.activateInfinite = true;
                this.showLoadMore = false;
            },
            async groupAds() {
                var config = {
                    method: "post",
                    url: "/api/groupAds",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: this.form_data,
                };

                await axios(config)
                    .then((response) => {
                        this.categories_data = response.data.result.categories;
                    })
                    .catch((reason) => {
                        this.error = reason;
                    }).finally(() => {
                    });
            },

            async catClick(val) {

                if(this.$route.params.category !== val.slug){
                    this.initialLoad = false;
                    this.loadingAds = true;

                    if(!this.disableMainCategoryClick){
                        this.$router.push({name: 'dealerCatalogByCategory',
                            params: {slug: this.$route.params.slug,maincategory: val.slug}
                        }).catch(async()=>{
                            await this.searchInputs();
                        })
                    }
                }
            },
            async getDealerInfo(){
                await axios.post('/api/users', {slug: this.$route.params.slug}).then(response =>{
                    if(response.data.success){
                        this.dealer = response.data.result;
                    }
                }).catch(e =>{
                    console.log(e)
                })
            },

            ts_updatePriceFrom(e) {
                this.form_data.filter["search-input"].price_from = e;
                this.searchInputs();
            },

            ts_updatePriceTo(e) {
                this.form_data.filter["search-input"].price_to = e;
                this.searchInputs();
            },
            ts_updateMileageFrom(e) {
                this.form_data.filter["search-input"].mileage_from = e;
                this.searchInputs();
            },
            ts_updateMileage(e) {
                this.form_data.filter["search-input"].mileage = e;
                this.searchInputs();
            },

            async ts_updateCurrency(e) {
                this.form_data.filter.currency = e;
                await this.searchInputs();
            },

            ts_updateYear(e) {
                this.form_data.filter["search-input"].year_from = e;
                this.searchInputs();
            },

            ts_updateYearTo(e) {
                this.form_data.filter["search-input"].year_to = e
                this.searchInputs();
            },

            async ts_updateSubcategory(e) {
                this.form_data.filter[
                    "search-input"
                    ].structure = this.ts_subcategory.options.find((x) => x.value === e).id;
                await this.searchInputs();
            },

            async ts_updateCountry(e) {
                this.form_data.filter[
                    "search-input"
                    ].country_id = this.ts_country.options.find((x) => x.value === e).id;
                await this.searchInputs();
            },
            async ts_updateCategory(e) {
                this.ts_category2.selected = 'All';
                this.ts_category3.selected = 'All';
                if (e === 'All')
                    this.form_data.filter["search-input"].parent = true;
                else
                    this.form_data.filter["search-input"].parent = false;

                this.form_data.filter["search-input"].brand_id = "";
                this.ts_brand.selected = 'All';

                this.form_data.filter["search-input"].category_id = this.ts_category.options.find(x => x.value === e).id;

                await this.searchInputs();

            },
            async ts_updateCategory2(e) {
                this.ts_category3.selected = 'All';
                if (e === 'All')
                    this.form_data.filter["search-input"].parent = true;
                else
                    this.form_data.filter["search-input"].parent = false;

                this.form_data.filter["search-input"].category_id = this.ts_category2.options.find(x => x.value === e).id;
                await this.searchInputs();

            },
            async ts_updateCategory3(e) {
                if (e === 'All')
                    this.form_data.filter["search-input"].parent = true;
                else
                    this.form_data.filter["search-input"].parent = false;

                this.form_data.filter["search-input"].category_id = this.ts_category3.options.find(x => x.value === e).id;
                await this.searchInputs();

            },
            async ts_updateBrand(e) {
                this.form_data.filter[
                    "search-input"
                    ].brand_id = this.ts_brand.options.find((x) => x.value === e).id;
                await this.searchInputs();
            },
            async setFav(adsID) {
                if (this.user != null) {
                    await axios
                        .post("/api/favorites/save", {advertisement_id: adsID})
                        .then((response) => {
                            if (response.data.success) {
                                this.ads_data.forEach(function (ads) {
                                    if (ads.id == adsID) {
                                        ads.fav = response.data.message == "Like" ? 2 : 1;
                                    }
                                });
                            } else {
                                console.log(response.data.message);
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                        });
                }
            },
            confirRemoveSalesRep(id){
                 if(this.removeSalesRepModal)
                     this.removeSalesRepModal = false;
                 else
                     this.removeSalesRepModal = true;

                this.selectedSalesRepId = id;
            },
            async removeSalesRep(){
                await this.$store.dispatch('global/setLoading', true);
                await axios.delete('/api/salesrep/'+this.selectedSalesRepId).then(response =>{
                    if(response.data.success){
                        this.$toast.open({
                            message: `<h2>Success!</h2> <p>${response.data.message}</p>`,
                            type: "success",
                            position: "top-right",
                        });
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
            },
            viewDetails(slug) {
                this.$router.push({name: 'details', params: slug})
            },
            viewDealers() {
                this.$router.push({name: 'dealers'})
            },
            reloadPage(){
                location.reload();
            },
            getPhoneWithCode(phone,user){
                let digits = 0;
                let dial_code = '';
                let result = '';

                if(user === null) return '';
                if(user.country === null) return '';
                if(phone === null) return '';

                digits = user.country.no_of_phone_digits;
                dial_code = phonecodes.phonecodes.find(x => x.code === user.country.code).dial_code;

                phone = phone.replace(/\D/g,'');


                if(phone.length > digits){
                    const startfrom = phone.length - digits;
                    phone = phone.substr(startfrom,digits);
                    result = '(' + dial_code+ ') ' + phone;
                }
                else
                    result = '(' + dial_code+ ') ' + phone;

                return result;
            },
            showPhone(){
                this.hiddenPhone = false;
                this.hiddenViewPhone = true;
            },
            async showCategoryBreadCrumb(e){
                await this.$store.dispatch('global/setCurrentCategoryDealer', e.id);

                await this.ts_getCategories(e.id);
                this.ts_category.selected = this.ts_category.options.find(x=> x.name === e.name).value;
                await this.searchInputs();
            },
            catName(cat){
                if(cat === 'Transport'){
                    return this.$t('transport')
                }else if(cat === 'Material Handling'){
                    return this.$t('material_handling');
                }else if(cat === 'Agriculture'){
                    return this.$t('agriculture')
                }else if(cat === 'Construction'){
                    return this.$t('construction')
                }else if(cat === 'Forestry Equipment'){
                    return this.$t('forestry_equipment')
                }else if(cat === 'Diverse'){
                    return this.$t('diverse_other');
                }else{
                    return cat;
                }
            },
            getRandomInt(min, max) {
                min = Math.ceil(min);
                max = Math.floor(max);
                return Math.floor(Math.random() * (max - min + 1)) + min;
            }
        },
        computed: {
            userName(){
                if(this.dealer != null){
                    if(this.dealer.name !== null)
                        return this.dealer.name;
                    else
                        return '';

                }else{
                    return '';
                }
            },
            userEmail(){
                if(this.dealer != null){
                    if(this.dealer.email !== null)
                        return this.dealer.email;
                    else
                        return '';

                }else{
                    return '';
                }
            },
            userDescription(){
                if(this.dealer != null){
                    if(this.dealer.description !== null)
                        return this.dealer.description;
                    else
                        return '';

                }else{
                    return '';
                }
            },
            userAddress(){
                if(this.dealer != null){
                    if(this.dealer.address !== null)
                        return this.dealer.address;
                    else
                        return '';

                }else{
                    return '';
                }
            },
            userCountry(){
                if(this.dealer != null){
                    if(this.dealer.country !== null){

                        if(this.dealer.country)
                            return this.dealer.country.name;
                        else
                            return '';
                    }
                }else{
                    return '';
                }
            },
            userPhone(){
                if(this.dealer != null){
                    if(this.dealer.phone !== null)
                        return this.getPhoneWithCode(this.dealer.phone, this.dealer);
                    else
                        return '';

                }else{
                    return '';
                }

            },
            userWebsite(){
                if(this.dealer != null){
                    if(this.dealer.website !== null) {
                        if (this.dealer.website.includes('http'))
                            return this.dealer.website.replace('http://','');
                        else
                            return this.dealer.website.replace('https://','');
                    }else{
                        return '';
                    }
                }else{
                    return '';
                }
            },
            userPhoto(){
                if(this.dealer != null){
                    if(this.dealer.photo_url !== null)
                        return this.dealer.photo_url;
                    else
                        return '';

                }else{
                    return '';
                }
            },
            salesRepresentatives(){
                if(this.dealer != null){
                    if(this.dealer.sales_representatives !== null)
                        return this.dealer.sales_representatives;
                    else
                        return [];

                }else{
                    return [];
                }
            },
            totalRecords() {
                return this.ads_data.length === 0 ? 0 : this.total_records
            },
            yrsOptions() {
                const yrNow = new Date().getFullYear()
                let yrs = []
                for (let i = 1930; i <= yrNow; i++) {
                    yrs.push({value: i})
                }

                return yrs.reverse();
            },
            ...mapGetters({
                user: 'auth/user',
                keyword: 'advertisement/searchKeyword',
                currentCategory: 'global/currentCategoryDealer',
                currentCurrency: 'global/currentCurrency'
            }),
        },
        watch: {
            keyword: async function (newValue, oldValue) {

                if (newValue !== '') {
                    this.form_data.filter.search = newValue;
                    this.searchForAll();
                } else {
                    this.form_data.filter.search = oldValue;
                }
            },
            currentCurrency: async function(newValue, oldValue){
                this.form_data.filter.currency = newValue;
                this.ts_currency.selected = newValue;
                await this.searchInputs();
            }
        }
    };
</script>
<style scoped>
    .user-details .card-specs {
        @apply flex;
    }
    .user-details .card-specs .label {
        @apply w-[25%];
    }
    .user-details .card-specs .value-2 {
        @apply w-[75%];
    }
</style>
<style lang="scss" scoped>
    .details h1 {
        @apply text-xl md:text-[2.14rem] font-headline;
    }
    .home-search-btn {
        @apply text-[0.9rem]
        }
    .user-details {
        @apply grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4;
    }
    .button-spacer {
        @apply mb-[1.4rem]
    }

</style>
