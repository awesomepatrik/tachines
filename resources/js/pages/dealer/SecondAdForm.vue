<template>
    <div class="grid grid-cols-1 lg:grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="col-span-1 lg:col-span-1 xl:col-span-2 bg-white mb-20 flex flex-col pb-10">

            <h1 class="form-title">{{$t('choose_your_category')}}</h1>
            <div class="icon-cont pb-10">
                <div v-for="category in categorySelection" class="category-selection">
                    <Category
                            :category="category"
                            @input="updateCategoryCard"
                            :selected="category.selected"
                    ></Category>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 px-5 mt-[0.6rem]">
                <Select
                        id="field-vehicle-type"
                        v-model="category.category1.value"
                        :options="category.category1.options"
                        :label="$t('category') + '-1'"
                        @input="updateCategory"
                        wrapper-class=" mb-3"
                        :disabled="category.category1.disabled"
                />
                <Select
                        id="field-vehicle-type"
                        v-model="category.category2.value"
                        :options="category.category2.options"
                        :label="$t('category') + '-2'"
                        @input="updateCategory2"
                        wrapper-class=" mb-3"
                        :disabled="category.category2.disabled"
                />
                <Select
                        id="field-vehicle-type"
                        v-model="category.category3.value"
                        :options="category.category3.options"
                        :label="$t('category') + '-3'"
                        @input="updateCategory3"
                        wrapper-class=" mb-3"
                        :disabled="category.category3.disabled"
                />
            </div>
            <div class="w-full flex justify-center my-[1.1rem]">
                <button-blue :handleClick="nextForms">{{$t('continue')}}</button-blue>
            </div>
        </div>
        <div class="col-span-1">
            <div class="bg-white mb-3">
                <h2 class="form-right-title">{{$t('place_your_advertisement')}}</h2>

                <div class="form-right-steps">
                    <div class="form-right-step-checked relative mr-5 w-6 pb-10">
                        <div class="bg-blue-700 flex items-center w-6 h-6 justify-center mr-5 z-10">
                            <span class="text-white font-bold">1</span>
                        </div>
                        <div class="line w-0.5 bg-gray-300 absolute h-full z-0 left-0 right-0 mx-auto"></div>
                    </div>
                    <div class="font-bold">
                        <p>{{$t('choose_your_category')}}</p>
                    </div>
                </div>
                <div class="form-right-steps">
                    <div class="relative mr-5 w-6 pb-10">
                        <div class="bg-gray-300 flex items-center w-6 h-6 justify-center mr-5 z-10">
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
                    <ProgressBar :progress="20"/>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import Container from "../../components/Container.vue";
    import Star from "../../components/Svg/Star.vue";
    import Agriculture from "../../components/Svg/Agriculture.vue";
    import Construction from "../../components/Svg/Construction.vue";
    import Transport from "../../components/Svg/Transport.vue";
    import Material from "../../components/Svg/Material.vue";
    import EdgeLast from "../../components/Svg/EdgeLast.vue";
    import Check from "../../components/Svg/Check.vue";
    import ProgressBar from "../../components/ProgressBar.vue";
    import Select from "../../components/Fields/Select.vue";
    import Category from "../../components/Category/Category";
    import {mapGetters} from "vuex";

    export default {
        middleware: "auth",
        data: () => ({
            category:{
                category1:{
                    options:[],
                    value:'All',
                    disabled:true
                },
                category2:{
                    options:[],
                    value:'All',
                    disabled:true
                },
                category3:{
                    options:[],
                    value:'All',
                    disabled:true
                }
            },
            categorySelection: [],
            category_value: "Diverse",
            payload: {},
            isEdit: true,
            form_data: {
                filter: {
                    count: 15,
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
                },
            },
        }),
        components: {
            Category,
            Check,
            Container,
            Transport,
            Construction,
            Agriculture,
            Material,
            EdgeLast,
            ButtonBlue,
            Select,
            Star,
            ProgressBar,
        },
        methods: {
            async loadCategoriesSelection(id) {

                await axios
                    .post("/api/groupAds",{category_id:id})
                    .then(async(response) => {
                        this.categorySelection = response.data.result.categories;
                        let categoryValue = response.data.result.categories.find(x => x.id === response.data.result.subcategories.categories1[0].id).name;

                        this.checkCategory(categoryValue);
                        this.getCategories(response.data.result,id);
                    })
                    .catch((reason) => {
                        console.log(reason);
                    });
            },
            async updateCategoryCard(event) {
                let id = this.categorySelection.find((x) => x.name === event).id;
                this.loadCategoriesSelection(id)
                this.checkCategory(event);
            },
            async getCategories(result,id) {

                if(result.subcategories.categories1){
                    this.category.category1.options = result.subcategories.categories1;
                    this.category.category1.value = 'All';
                    if(result.hierarchy[1]){
                        this.category.category1.value = result.subcategories.categories1.find(x => x.id === result.hierarchy[1].id).name;
                    }else{
                        this.category.category2.value = 'All';
                        this.category.category3.value = 'All';
                    }

                    this.category.category1.disabled = false;
                    this.category.category2.disabled = true;
                    this.category.category3.disabled = true;
                    this.payload.category_id = id;
                }

                if(result.subcategories.categories2){
                    this.category.category2.options = result.subcategories.categories2;

                    if(result.hierarchy[2]) {
                        this.category.category2.value = result.subcategories.categories2.find(x => x.id === result.hierarchy[2].id).name;
                    }else{
                        this.category.category2.value = 'All';
                    }

                    this.category.category1.disabled = false;
                    this.category.category2.disabled = false;
                    this.category.category3.disabled = true;

                    this.payload.category_id = id;
                }

                if(result.subcategories.categories3){
                    this.category.category3.options = result.subcategories.categories3;

                    if(result.hierarchy[3]) {
                        this.category.category3.value = result.subcategories.categories3.find(x => x.id === result.hierarchy[3].id).name;
                    }

                    this.category.category1.disabled = false;
                    this.category.category2.disabled = false;
                    this.category.category3.disabled = false;
                    this.payload.category_id = id;
                }
            },
            updateCategory(event) {
                let id = this.category.category1.options.find((x) => x.value === event).id;
                this.category.category1.value = event;
                this.payload.category_id = id;
                this.payload.category = event;
                this.loadCategoriesSelection(id)
                this.checkCategory(event);
            },
            updateCategory2(event) {
                let id = this.category.category2.options.find((x) => x.value === event).id;
                this.category.category2.value = event;
                this.payload.category_id = id;
                this.payload.category = event;
                this.loadCategoriesSelection(id)
                this.checkCategory(event);
            },
            updateCategory3(event) {
                let id = this.category.category3.options.find((x) => x.value === event).id;
                this.category.category3.value = event;
                this.payload.category_id = id;
                this.payload.category = event;
                this.checkCategory(event);
            },
            checkCategory(category) {
                this.categorySelection.forEach(function (item) {
                    if (item.name === category) {
                        item.selected = true;
                    } else {
                        item.selected = false;
                    }
                });
            },
            async nextForms() {
                await this.$store.dispatch(
                    "advertisement/updateAdvertisement",
                    this.payload
                );
                this.$router.push({name: "dealer.thirdAdForm"});
            },
        },
        computed: mapGetters({
            advertisementPayload: "advertisement/payload",
        }),
        async mounted() {
            this.payload = this.advertisementPayload;
            this.payload.category = "All";
            await this.loadCategoriesSelection(this.payload.category_id);
            await this.$store.dispatch("global/setLoading", false);
        },
    };
</script>
<style lang='scss'>
    .icon-cont .category-list div:nth-child(1) svg {
        @apply w-[57%] mx-auto;
    }

    .category-selection .categ-title {
        @apply mb-[0.6rem];
    }
</style>
<style lang="scss" scoped>
    .icon-cont {
        @apply mx-5 mt-12 grid grid-cols-12 gap-4;
    }

    .category-selection {
        @apply border border-transparent hover:border-black col-span-12 xxs:col-span-12 xs:col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-4 xl:col-span-4 2xl:col-span-3 transition duration-200 ease-in-out cursor-pointer flex justify-center items-center;
    }
</style>
