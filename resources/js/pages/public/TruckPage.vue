<template>
    <div>
        <details-container>
            <bread-crumbs-wrapper>
                <bread-crumbs-trail/>
                <bread-crumbs-trail v-for="(category,index) in categories" :key="index" :text="category.name" :category="category" @getCategory="getCategory"/>
                <bread-crumbs-trail :text="brandName" @getText="getText"/>
                <bread-crumbs-trail
                        :last="true"
                        :text="adTitle"
                />
            </bread-crumbs-wrapper>
            <!-- <div class="w-full grid grid-cols-1 md:grid-cols-3 lg:gap-4"> -->
            <div class="w-full md:flex mt-[-0.5rem]">
                <div class="md:w-[39%] flex flex-col">
                    <template v-if="sliderImages.length > 0">
                        <div>
                            <splide
                                    :options="primaryOptions"
                                    ref="primary"
                                    :key="'primary-' + componentKey"
                                    @splide:click="clickedSlider"
                            >
                                <splide-slide
                                        v-for="(slide,i) in sliderImages"
                                        v-bind:key="'sliderImage'+i"
                                >
                                    <img :src="slide.image_url"/>
                                </splide-slide>
                            </splide>
                        </div>
                        <div class="my-3">
                            <splide
                                    :options="secondaryOptions"
                                    ref="secondary"
                                    :key="'secondary-' + componentKey"
                            >
                                <splide-slide
                                        v-for="(slide,i) in sliderImagesSecondary"
                                        v-bind:key="'sliderImagesSecondary'+i"
                                >
                                    <img :src="slide.image_url"/>
                                </splide-slide>
                            </splide>
                        </div>
                    </template>
                    <template v-else>
                        <no-picture/>
                    </template>
                </div>
                <div class="brand">
                    <h1 class="brand__name">
                        {{ adTitle }}
                    </h1>
                    <h2 class="brand__categ">
                        {{ ad_data == null ? "" : ad_data.original_price }}
                    </h2>
                    <div class="brand__data">
                        <template v-if="ad_data !== null && ad_data.year">
                            <specs
                                    :label="$t('manufacturing_date')+':'"
                                    :value="ad_data == null ? '' : ad_data.year"
                            />
                        </template>

                        <template v-if="ad_data !== null && ad_data.mileage">
                            <specs
                                    :label="$t('kilometers') +':'"
                                    :value="ad_data == null  ? '' : ad_data.mileage.trim() === '' ? '' :  ad_data.mileage + ' km'"
                            />
                        </template>

                        <template v-if="ad_data !== null && ad_data.location !== null">
                            <specs
                                    :label="$t('location')"
                                    :value="ad_data == null ? '' : ad_data.location"
                            />
                        </template>

                        <template v-if="ad_data !== null && ad_data.location === null">
                            <specs
                                    :label="$t('location')"
                                    :value=" userAddress + ', ' + userCountry"
                            />
                        </template>

                        <template v-if="ad_data !== null && ad_data.model">
                            <specs
                                    :label="$t('model')"
                                    :value="ad_data == null ? '' : ad_data.model"
                            />
                        </template>

                        <template v-if="ad_data !== null && ad_data.weight">
                            <specs
                                    :label="$t('total_weight')"
                                    :value="ad_data == null ? '' : ad_data.weight"
                            />
                        </template>

                        <specs
                                label="Tachines ID"
                                :value="ad_data == null ? '' : ad_data.id"
                        />

                    </div>
                    <div class="description-html" v-html="description"></div>
                </div>
            </div>

            <div class="details-btns">
                <div class="md:w-1/3 px-2">
                    <button-black class="text-xs w-full" size="lg" :href="userWebsite" target="_blank">
                        {{userWebsiteSliced }}
                    </button-black>
                </div>
                <div class="md:w-1/3 px-2">
                    <button-blue-light class="text-xs w-full" size="lg" :handleClick="() => {contactLogs(ad_data);}">
                        {{$t('send_a_message')}}
                    </button-blue-light>
                </div>
                <div class="md:w-1/3 px-2">
                    <template v-if="viewPhone">
                        <button-blue size="lg" class="w-full" :href="'tel:' + userPhone">
                            <img :src="'https://hatscripts.github.io/circle-flags/flags/' + userCountryCode.toLowerCase() +'.svg'" class="mr-1 object-contain w-5">{{userPhone}}
                        </button-blue>
                    </template>

                    <template v-else>
                        <button-blue size="lg" class="w-full" :handle-click="showPhoneButton">
                            <img :src="'https://hatscripts.github.io/circle-flags/flags/' + userCountryCode.toLowerCase() +'.svg'" class="mr-1 object-contain w-5"> {{userPhone.slice(0,9)}} .... <a href="#" class="text-sm text-white font-bold font-headline"> {{$t('view')}}</a>
                        </button-blue>
                    </template>
                </div>
            </div>
        </details-container>
        <details-container>
            <div class="grid grid-cols-6 gap-4">
                <div class="col-span-6 lg:col-span-1 flex items-center justify-center lg:justify-start">
                    <profile-pic :img="userPhoto"/>
                </div>

                <div class="col-span-6 lg:col-span-5 w-full">
                    <div class="w-full mb-2">
                        <h1 class="font-bold cursor-pointer hover:underline" @click="handleDealerName">
                            {{ userName }}
                        </h1>
                        <p class="text-gray-800 text-base font-bold mb-2">
                            {{salesRep}}
                        </p>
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
                                    label="Email:"
                                    :value="userEmail"
                                    :handleClick="() => {contactLogs(ad_data);}"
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
                                        :value="userPhone.slice(0,9) + ' .... View'"
                                        :hide="hiddenViewPhone"
                                />
                            </div>


                            <card-specs
                                    label="Website:"
                                    :value="userWebsiteInfo"
                                    :href="userWebsite"
                                    target="_blank"
                            />
                        </div>
                    </div>

                </div>
            </div>


        </details-container>
        <details-container v-if="ad_data && ad_data.details.length > 0">
            <h1 class="text-2xl font-bold">{{$t('technical_information')}}:</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 my-10">
                <template v-if="ad_data">
                    <div
                            class="w-full"
                            v-for="detail in ad_data.details"
                            v-bind:key="detail.id"
                    >
                        <template v-if="detail.category_details.name !== 'transmission'">
                            <h2 class="text-xl mb-8 capitalize-first">{{ detail.category_details.name.replaceAll('_', ' ') }}</h2>
                            <template v-for="ad_detail in detail.advertisment_details">
                                <specs
                                        v-if="ad_detail.value"
                                        :label="ad_detail.label.replaceAll('_', ' ')"
                                        :value="ad_detail.value"
                                        v-bind:key="ad_detail.id"
                                />
                            </template>
                        </template>

                    </div>
                </template>
            </div>
        </details-container>
        <details-container>
            <read-more>
                <h1 ref="description" class="description-cls text-2xl font-bold">
                    {{$t('description')}}:
                </h1>

                <div
                        class="my-5 w-full md:w-3/4 mx-auto text-sm"
                        v-html="ad_data == null ? '' : ad_data.description"
                ></div>
            </read-more>
        </details-container>

        <div class="w-full mt-8">
            <h1 class="title">{{$t('related_vehicle')}}:</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 my-10">
                <template v-for="vehicle in relatedVehiclesData">
                    <advertisement-card
                            :advertisement="vehicle"
                            @click="viewDetails"
                            v-bind:key="vehicle.id"
                    ></advertisement-card>
                </template>
            </div>
        </div>
        <div class="w-full">
            <h1 class="title">{{$t('frequently_view_by_customers')}}:</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 my-10">
                <template v-for="vehicle in mostViewAd">
                    <advertisement-card
                            :advertisement="vehicle"
                            @click="viewDetails"
                            v-bind:key="vehicle.id"
                    ></advertisement-card>
                </template>
            </div>
        </div>
        <light-box
                v-if="lightbox.show === true"
                :media="media"
                :startAt="lightbox.index"
                @onClosed="closedLightbox"
                @onImageChanged="changedLightbox"
        />
    </div>
</template>

<script>
    import "@splidejs/splide/dist/css/themes/splide-default.min.css";

    import Splide from "@splidejs/vue-splide/src/js/components/Splide.vue";
    import SplideSlide from "@splidejs/vue-splide/src/js/components/SplideSlide.vue";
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
    import CardButtons from "../../components/Card/CardButtons.vue";
    import CardBody from "../../components/Card/CardBody.vue";
    import CardFooter from "../../components/Card/CardFooter.vue";
    import AdvertisementCard from "../../components/Card/AdvertisementCard";
    import {createSlides} from "../../utils/createSlides";
    import VueClamp from "vue-clamp";
    import DetailsContainer from "../../components/Container/Details";
    import ReadMore from "../../components/ReadMore";
    import LightBox from "vue-image-lightbox";
    import $ from "jquery";

    require("readmore-js");
    import ProfilePic from "../../components/ProfilePic";
    import * as phonecodes from '../../constants/countryphonecodes';
    import NoPicture from "../../components/NoPicture";

    export default {
        metaInfo() {
            return {
                title: this.adTitle,
                meta: [
                    {name: 'title', content: this.adTitle},
                    {name: 'description', content: this.description},
                    {name: 'keywords', content: ''},
                    {property: 'og:title', content: this.adTitle},
                    {property: 'og:description', content: this.description},
                    {property: 'og:image', content: this.imagePreview},
                    {property: 'og:image:url', content: this.imagePreview},
                    {property: 'og:image:secure_url', content: this.imagePreview},
                ]
            }
        },
        components: {
            NoPicture,
            AdvertisementCard,
            BreadCrumbsWrapper,
            BreadCrumbsTrail,
            Navbar,
            Container,
            FooterLayout,
            ButtonBlack,
            ButtonBlue,
            ButtonBlueLight,
            Splide,
            SplideSlide,
            Specs,
            CardWrapper,
            CardBody,
            CardFooter,
            CardSpecs,
            CardThumb,
            CardButtons,
            VueClamp,
            DetailsContainer,
            ReadMore,
            LightBox,
            ProfilePic,
        },
        data() {
            return {
                primaryOptions: {
                    type: "loop",
                    perPage: 1,
                    perMove: 1,
                    gap: "1rem",
                    pagination: false,
                    heightRatio: 0.83,
                    arrows: true,
                    cover: true,
                },
                secondaryOptions: {
                    type: "slide",
                    rewind: true,
                    gap: "1rem",
                    pagination: false,
                    fixedWidth: 93,
                    fixedHeight: 70,
                    arrows: false,
                    cover: true,
                    // focus: "center",
                    isNavigation: true,
                    updateOnMove: true,
                },
                count: 0,
                ad_data: null,
                relatedVehiclesData: null,
                mostViewAd: null,
                slides: createSlides(),
                sliderImages: [],
                sliderImagesSecondary: [],
                componentKey: 0,
                form_data: {
                    filter: {
                        count: 4,
                        "search-input": {
                            category_id: 1,
                            mileage: 0,
                            mileage_from : 0,
                            price_from : 0,
                            price_to: 0,
                            parent_id:null
                        },
                        search: "",
                        currency: "DKK",
                    },
                },
                categories: [],
                lightbox: {
                    show: false,
                    index: 0,
                },
                viewPhone:false,
                hiddenPhone:true,
                hiddenViewPhone:false
            };
        },
        async beforeRouteEnter(to, from, next) {
            let form_data = {
                slug: to.params.slug,
                currency: "DKK",
            };

            await axios
                .post("/api/ads/details", form_data)
                .then((response) => {
                    if (response.data.success) {
                        next((vm) => vm.setDetails(response.data.result));
                    } else {
                        console.log(response.data.message);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        async beforeRouteUpdate(to, from, next) {
            let form_data = {
                slug: to.params.slug,
                currency: "DKK",
            };

            //this.$store.dispatch("global/setLoading", true);
            await axios
                .post("/api/ads/details", form_data)
                .then((response) => {
                    if (response.data.success) {
                        this.setDetails(response.data.result);
                        next();
                    } else {
                        console.log(response.data.message);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
                .finally((response) => {
                    this.$store.dispatch("global/setLoading", false);
                });
        },
        methods: {
            async contactLogs(data) {
                var url =
                    data == null ? "" : data.sales_rep != null ? data.sales_rep.email !== null ? "mailto:" + data.sales_rep.email : "" : data.user.email !== null ? "mailto:" + data.user.email : "";

                let form_data = {
                    advertisement_id: data.id,
                    advertisement_user_id: data.user.id,
                };

                await axios
                    .post("/api/contactlogs/save", form_data)
                    .then((response) => {
                        if (response.data.success) {
                            // console.log(response.data.result);
                        } else {
                            // console.log(response.data.message);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });

                if (url != "") {
                    document.location = url;
                }
            },
            forceRenderer() {
                this.componentKey += 1;
            },
            async setDetails(details) {
                this.sliderImages = [];
                this.forceRenderer();
                this.$nextTick(function () {
                    this.$refs.primary.sync(this.$refs.secondary.splide);
                });
                this.ad_data = details;
                this.sliderImages = details.images;
                this.sliderImagesSecondary = details.images;
                this.categories = details.category.hierarchy;
                this.form_data.filter["search-input"].category_id = details.category.id;
                this.form_data.filter["search-input"].parent_id = details.category.hierarchy[0].id;
                await this.relatedVehicles();
                await this.frequentViewAd();
                await this.$store.dispatch("global/setLoading", false);
            },
            viewDetails(slug) {
                this.$router.push({name: "details", params: slug }).catch(()=>{ window.scrollTo(0,0)});
            },
            async relatedVehicles() {
                await axios
                    .post("/api/ads", this.form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.relatedVehiclesData = response.data.result.data;
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            async frequentViewAd() {
                let form_data = {
                    count: 4,
                    currency: "DKK",
                };

                await axios
                    .post("/api/ads/mostViewed", form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.mostViewAd = response.data.result;
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },
            nextForm() {
                console.log(this.images);
            },
            clickedSlider(e) {
                this.lightbox.show = true;
                this.lightbox.index = e.index;
            },
            closedLightbox(e) {
                this.lightbox.show = false;
            },
            changedLightbox(e) {
                this.$refs.primary.splide.go(e);
            },
            handleDealerName() {
                if (this.ad_data != null && this.ad_data.user.slug) {
                    const slug = this.ad_data.user.slug
                    //this.$store.dispatch("global/setLoading", true);
                    this.$router.push({name: "dealerCatalog", params: {slug: slug}});
                }
            },
            getPhoneWithCode(phone,user){
                let digits = 0;
                let dial_code = '';
                let result = '';

                if(user === null) return '';
                if(user.country === null) return '';
                if(phone === null) phone = user.phone;
                if(phone === null)  return '';

                digits = user.country.no_of_phone_digits;
                dial_code = phonecodes.phonecodes.find(x => x.code === user.country.code).dial_code;

                phone = phone.replace(/\D/g,'');

                if(phone.length > digits){
                    const startfrom = phone.length - digits;
                    phone = phone.substr(startfrom, digits);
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
            showPhoneButton(){
                this.viewPhone = true;
            },
            getCategory(category){
                let queries = {};
                let index = null;
                index = this.ad_data.category.hierarchy.findIndex(x => x.name === category.name);

                switch(index){
                    case 1:
                        queries ={
                            category:this.ad_data.category.hierarchy[1].name,
                            category_id: category.id
                        };
                        break;
                    case 2:
                        queries ={
                            category:this.ad_data.category.hierarchy[1].name,
                            category2:this.ad_data.category.hierarchy[2].name,
                            category_id: category.id
                        };
                        break;
                    case 3:
                        queries ={
                            category:this.ad_data.category.hierarchy[1].name,
                            category2:this.ad_data.category.hierarchy[2].name,
                            category3:this.ad_data.category.hierarchy[3].name,
                            category_id: category.id
                        };
                        break;
                }

                this.$router.push({name: 'category',
                    params: {maincategory: this.ad_data.category.hierarchy[0].slug},
                    query: queries
                })
            },
            getText(text){
                this.$router.push({name: 'home',
                    query: {
                        brand:text
                    }
                })
            }
        },
        computed: {
            keyword() {
                return this.$store.state.advertisement.searchKeyword;
            },
            description() {
                return this.ad_data == null ? "" : this.ad_data.description;
            },
            strippedDescription() {
                let regex = /(<([^>]+)>)/gi;
                return this.ad_data == null
                    ? ""
                    : this.ad_data.description.replace(regex, "");
            },
            adTitle() {

                let title = '';
                if (this.ad_data != null) {
                    if (this.ad_data.brand === null)
                        title = this.ad_data.model;
                    else
                        title = this.ad_data.brand.name + ' ' + this.ad_data.model;
                }
                return title;
            },
            brandName() {
                let brand = '';
                if (this.ad_data != null) {
                    if (this.ad_data.brand == null)
                        brand = '';
                    else
                        brand = this.ad_data.brand.name;
                }

                return brand;
            },
            userName(){
                if(this.ad_data != null){
                    if(this.ad_data.user != null)
                        return this.ad_data.user.name;
                    else
                        return '';
                }else{
                    return '';
                }
            },
            salesRep(){
                if(this.ad_data != null){
                    if(this.ad_data.sales_rep != null)
                        return this.ad_data.sales_rep.name;
                    else
                        return '';
                }else{
                    return '';
                }
            },
            salesRepPhoneSliced(){
                if(this.ad_data != null){
                    if(this.ad_data.sales_rep !== null){

                        if(this.ad_data.sales_rep.phone !== null)
                            return this.ad_data.sales_rep.phone.slice(0, 6) + '... call' ;
                        else
                            return '';
                    }else if(this.ad_data.user !== null) {

                        if (this.ad_data.user.phone !== null)
                            return 'tel:' + this.ad_data.user.phone.slice(0, 6)+ '... call';
                        else
                            return '';
                    }else{
                        return '';
                    }
                }else{
                    return '';
                }
            },
            userDescription() {
                if(this.ad_data != null){
                    if(this.ad_data.user != null)
                        return this.ad_data.user.description;
                    else
                        return '';
                }else{
                    return '';
                }
            },
            userWebsite(){
                if(this.ad_data != null){
                    if(this.ad_data.user != null)
                        if(this.ad_data.user.website != null && this.ad_data.user.website !== ''){
                            if(this.ad_data.user.website.includes('http')){
                                return this.ad_data.user.website;
                            }else{
                                let website = this.ad_data.user.website.replace('https://','');
                                return 'https://'+ website;
                            }
                        }else{
                            return window.location.protocol + '//' + window.location.hostname + '/vehicle/catalog/dealers/' + this.ad_data.user.slug;
                        }
                    else
                        return window.location.protocol + '//' + window.location.hostname + '/vehicle/catalog/dealers/' + this.ad_data.user.slug;
                }else{
                    return ''
                }
            },
            userWebsiteInfo(){
                if(this.ad_data != null){
                    if(this.ad_data.user != null)
                        if(this.ad_data.user.website != null && this.ad_data.user.website !== ''){
                            if(this.ad_data.user.website.includes('http')){
                                return this.ad_data.user.website;
                            }else{
                                return this.ad_data.user.website;
                            }
                        }else{
                            return '';
                        }
                    else
                        return '';
                }else{
                    return '';
                }
            },
            userWebsiteSliced(){
                if(this.ad_data === null)  return  this.$t('go_to_dealer_page');
                if(this.ad_data.user === null) return  this.$t('go_to_dealer_page');
                if(this.ad_data.user.website === null || this.ad_data.user.website === '')  return this.$t('go_to_dealer_page');

                let website = this.ad_data.user.website.replace('http://','');
                website = website.replace('https://','');
                website = website.replace('/','');

                return website;
            },
            userCountryCode(){
                if(this.ad_data == null) return 'DK';

                if(this.ad_data.sales_rep != null){
                    if(this.ad_data.sales_rep === null) return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg"">';
                    if(this.ad_data.sales_rep.dealer === null) return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg"">';
                    if(this.ad_data.sales_rep.dealer.country === null) return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg">';
                    if(this.ad_data.sales_rep.dealer.country.code === null || this.ad_data.sales_rep.dealer.country.code === '') return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg">';

                    return  this.ad_data.sales_rep.dealer.country.code;
                }
                else if(this.ad_data.user != null){
                    if(this.ad_data.user === null) return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg">';
                    if(this.ad_data.user.country === null) return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg">';
                    if(this.ad_data.user.country.code === null || this.ad_data.user.country.code === '') return '<img src="https://hatscripts.github.io/circle-flags/flags/dk.svg">';

                    return this.ad_data.user.country.code;
                }else
                    return 'DK';
            },
            userPhone(){
                if(this.ad_data != null){
                    if(this.ad_data.sales_rep != null)
                        return this.getPhoneWithCode(this.ad_data.sales_rep.phone, this.ad_data.sales_rep.dealer);
                    else if(this.ad_data.user != null)
                        return this.getPhoneWithCode(this.ad_data.user.phone, this.ad_data.user);
                    else
                        return ''

                }else{
                    return '';
                }
            },
            userAddress() {
                if(this.ad_data != null){
                    if(this.ad_data.user != null)
                        return this.ad_data.user.address;
                    else
                        return '';
                }else{
                    return '';
                }
            },
            userCountry() {
                if(this.ad_data != null){
                    if(this.ad_data.user != null){
                        if(this.ad_data.user.country !== null)
                            return this.ad_data.user.country.name;
                        else
                            return '';

                    }else{
                        return '';
                    }

                }else{
                    return '';
                }
            },
            userPhoto(){
                if(this.ad_data != null){
                    if(this.ad_data.user != null)
                        return this.ad_data.user.photo_url;
                    else
                        return ''

                }else{
                    return '';
                }
            },
            userEmail(){
                if(this.ad_data != null){
                    if(this.ad_data.sales_rep != null)
                        return this.ad_data.sales_rep.email;
                    else if(this.ad_data.user != null)
                        return this.ad_data.user.email;
                    else
                        return ''

                }else{
                    return '';
                }
            },
            media() {
                const media = this.sliderImages.map((v) => {
                    const media = {
                        thumb: v.image_url,
                        src: v.image_url,
                    };
                    return media;
                });
                return media;
            },
            imagePreview(){
                if(this.ad_data != null){
                        return this.ad_data.image_preview;
                }else{
                    return '';
                }
            },
        },
        watch: {
            keyword: async function (newValue, oldValue) {
                if (newValue !== oldValue) {
                    this.form_data.filter.search = newValue;
                } else {
                    this.form_data.filter.search = oldValue;
                }
                this.$router.push({name: "welcome"});
            }
        },
        mounted() {
            $(document).ready(function () {
                $(".description-html").find('br').wrap('<div style="height: 0px;overflow: hidden;"></div>');
                $(".description-html").readmore({
                    collapsedHeight: 95,
                    heightMargin: 16,
                    embedCSS: false,
                    moreLink:
                        '<a href="#" class="description-html-rm underline text-xs text-blue-light cursor-pointer">Read more</a>',
                });
                $(".description-html-rm").wrap(
                    '<div class="description-html-rm2"></div>'
                );
                $(".description-html-rm2").html(
                    '<a class="description-html-rm underline text-xs text-blue-light cursor-pointer">Read more</a>'
                );
                $(".description-html-rm").click(function () {
                    $("html, body").animate(
                        {
                            scrollTop:
                            $(".description-cls").offset().top - $("header").height(),
                        },
                        300
                    );
                });
            });
        },
    };
</script>
<style>
.brand__data .specs > div:nth-child(1) {
  @apply w-[26%];
}
.brand__data .specs > div:nth-child(2) {
  @apply w-[74%];
}
.details .specs > div:nth-child(1) {
  @apply w-[35%];
  text-overflow: ellipsis;
  overflow: hidden;
}
.details .specs > div:nth-child(2) {
  @apply w-[60%];
}
.user-details .card-specs {
  @apply flex;
}
.user-details .card-specs .label {
  @apply w-[25%];
}
.user-details .card-specs .value-2 {
  @apply w-[75%];
}
.capitalize-first::first-letter {
    text-transform: uppercase;
}
</style>
<style scoped lang='scss'>
.details {
  margin-top: 0.75rem;
  @media (min-width: 768px) {
    margin-top: 0;
  }
}
.details h1 {
  @apply text-xl md:text-[2.14rem] font-headline;
}
.details > h1 + div .specs {
  @apply flex;
}
.details h2 {
  @apply font-headline font-bold md:text-[1.38rem] text-lg capitalize;
}
.details-btns {
  @apply min-h-[2.7rem] md:flex my-[2rem] w-full;
}
.details-btns > div {
  @apply flex md:w-1/3 w-full md:my-0 my-3;
}
.details-btns > div > button,
.details-btns > div > a {
  @apply leading-4 p-3 flex justify-center items-center #{!important};
}
.brand {
  @apply md:w-[61%] lg:pl-[12%] md:pl-5;
}
.brand__name {
  @apply md:text-[2.15rem] text-3xl font-bold font-headline leading-[2.7rem] #{!important};
}
.brand__data {
  @apply mb-[1.9rem] mt-[0.9rem] w-full;
}
.brand__data .specs {
  @apply flex w-full;
}
.brand__categ {
  @apply text-[0.95rem] font-bold uppercase mb-[1.1rem];
}
.user-details {
  @apply grid grid-cols-1 lg:grid-cols-2 gap-4;
}
.title {
  @apply md:text-[2.15rem] text-2xl font-bold text-center font-headline;
}
.description-html {
  @apply overflow-hidden;
}
</style>
