<template>
    <div class="flex flex-col">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            <panel title="Basic Information" wrapper-class="col-span-1 h-auto mb-10">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center ">

                    <div class="cols-span-1 lg:col-span-2">
                        <Select id="ddlDealer" @input="dealerChange" v-model="dealers.selected"
                                :options="dealers.options" label="Dealer"/>
                    </div>

                    <div class="col-span-1 ">
                        <Select id="ddlCategory" @input="categoryChange" v-model="category.selected"
                                :options="category.options" label="Category"/>
                    </div>

                    <div class="col-span-1 ">
                        <Select id="ddlStructure" @input="subCategoryChange" v-model="subcategory.selected"
                                :options="subcategory.options" label="Structure"/>
                    </div>

                    <div class="cols-span-1">
                        <Select id="ddlBrand" @input="brandChange" v-model="brand.selected" :options="brand.options"
                                label="Brand"/>
                    </div>

                    <div class="col-span-1">
                        <Input type="number" id="txtYear" v-model="payload.year" label="Year"/>
                    </div>

                    <div class="cols-span-1 lg:col-span-2">
                        <Input type="text" id="txtModel" v-model="payload.model" label="Model"/>
                    </div>

                </div>

            </panel>

            <panel title="Details" wrapper-class="col-span-1 h-auto mb-10">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
                    <div class="col-span-1">
                        <Input type="text" id="txtRefnr" v-model="payload.refnr" label="Ref. nr."/>
                    </div>

                    <div class="col-span-1">
                        <Input type="text" id="txtStelnr" v-model="payload.stelnr" label="Stelnummer"/>
                    </div>

                    <div class="col-span-1">
                        <Input type="text" id="txtDateRegistered" v-model="payload.date_registered" label="Date Registered"/>
                    </div>

                    <div class="col-span-1">
                        <Select id="ddlCurrency" @input="currencyChange" v-model="currency.selected"
                                :options="currency.options" label="Currency"/>
                    </div>

                    <div class="col-span-1">
                        <Input type="text" id="txtMileage" v-model="payload.mileage" label="Mileage"/>
                    </div>

                    <div class="col-span-1">
                        <Input type="text" id="txtAksel" v-model="payload.aksel" label="Aksel"/>
                    </div>

                    <div class="col-span-1">
                        <Input type="text" id="txtPrice" v-model="payload.price" label="Price"/>
                    </div>

                    <div class="cols-span-1">
                        <Select id="ddlStatus" @input="statusChange" v-model="status.selected"
                                :options="status.options" label="Status"/>
                    </div>
                </div>

            </panel>

            <panel title="Description" wrapper-class="col-span-1 mb-10 ">

                <vue-editor id="editor" v-model="payload.description" class="border border-gray-200"></vue-editor>

            </panel>

            <panel title="Technical Information" wrapper-class="col-span-1 h-auto mb-10">
                <accordion>
                    <div v-for="detail in payload.details">
                        <accordion-item trigger-class="bg-blue-200 border-t-2 p-2"
                                        content-class="grid grid-cols-1 lg:grid-cols-6 gap-4 border-1 border border-black-100 p-4">
                            <template slot="accordion-trigger">
                                <h3 class="text-xl font-bold">{{detail.category}}</h3>
                            </template>

                            <template slot="accordion-content" v-for="ad_detail in detail.ad_details">
                                <div class="col-span-6 lg:col-span-3 xl:col-span-2">
                                    <Input :label="ad_detail.label" wrapper-class="field-wrapper mt-3 "
                                           :value="ad_detail.value" v-model="ad_detail.value"/>
                                </div>
                            </template>

                        </accordion-item>
                    </div>
                </accordion>
            </panel>

            <panel title="Images" wrapper-class="col-span-1 lg:col-span-2 h-auto mb-10 ">

                <div class="col-span-1 lg:col-span-12 mb-5">
                    <image-uploader v-model="images"
                                    @input="upateImages"
                                    @remove="removeImage"
                    />
                </div>
            </panel>

            <panel title="Video" wrapper-class="col-span-1 lg:col-span-2  h-auto mb-10">
                <div class="col-span-1 lg:col-span-12 mb-5">
                    <Input
                            label="Video Url"
                            v-model="payload.video_url"
                            id="txtVideo"
                    />

                    <VideoEmbed :url="payload.video_url"/>
                </div>
            </panel>
        </div>
        <div class="flex w-full justify-end mt-10">
            <button-red to="/admin/advertisement" extra-css="mr-3">Cancel</button-red>
            <button-blue :handle-click="save">Save</button-blue>
        </div>
    </div>

</template>

<script>
    import {mapGetters} from 'vuex';
    import Input from "../components/Input";
    import Select from "../components/Select";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import {VueEditor} from "vue2-editor";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import Accordion from "../../../components/Accordion/Accordion";
    import AccordionItem from "../../../components/Accordion/AccordionItem";
    import ImageUploader from "../../../components/Fields/ImageUploader";
    import VideoEmbed from "../../../components/Fields/VideoEmbed";
    import Panel from "../../../components/Panel";

    export default {
        name: "info",
        components: {
            Panel,
            VideoEmbed,
            ImageUploader, AccordionItem, Accordion, ButtonRed, ButtonBlue, Select, Input, VueEditor
        },
        data() {
            return {
                slug: this.$route.params.slug,
                dealer: '',
                payload: {},
                dealers:{
                    selected:'',
                    options: []
                },
                category: {
                    selected: '',
                    options: []
                },
                subcategory: {
                    selected: '',
                    options: []
                },
                brand: {
                    selected: '',
                    options: []
                },
                currency: {
                    selected: '',
                    options: []
                },
                status: {
                    selected: 'Active',
                    options: [
                        {id: true, value: 'Active'},
                        {id: false, value: 'Inactive'}
                    ]
                },
                images: []
            }
        },
        beforeRouteEnter(to, from, next){
            next((vm) => vm.loadData(to.params.slug));
        },
        beforeRouteUpdate(to, from, next){
            this.loadData(to.params.slug);
            next();
        },
        methods: {
            async loadData(slug){
                // this.$store.dispatch('global/setLoading', true);
                await this.$store.dispatch('advertisement/clearPayloadAds');
                this.payload = this.advertisementPayload;
                await this.getDealers();
                await this.getCategories();
                await this.getSubCategories();
                await this.getBrands();
                await this.getCurrencies();

                if(slug){
                    await this.getAdDetails(slug);
                }else{
                    this.images = [];
                    this.dealers.selected = '';
                    this.category.selected = '';
                    this.subcategory.selected = '';
                    this.brand.selected = '';
                    this.currency.selected = '';
                }
                this.$store.dispatch('global/setLoading', false);
            },
            upateImages(event) {
                this.payload.stateImages = event;
            },
            removeImage(event) {
                this.payload.images = this.payload.images.filter((x) => x !== event);
            },
            async getAdDetails(slug) {
                console.log(slug);
                await axios.post('/api/admin/ads/details', {
                    slug: slug,
                }).then(response => {
                    if (response.data.success) {
                        this.category.selected = response.data.result.category.name;
                        this.subcategory.selected = response.data.result.subcategory === null ? '' : response.data.result.subcategory.name;
                        this.brand.selected = response.data.result.brand.name;
                        this.status.selected = this.status.options.find(x => x.id === response.data.result.active).value;
                        this.currency.selected = this.currency.options.find(x => x.id === response.data.result.currency_id).value;
                        this.dealers.selected = response.data.result.user.company_name;
                        this.payload.id = response.data.result.id;
                        this.payload.category = response.data.result.category.name;
                        this.payload.category_id = response.data.result.category.id;
                        this.payload.brand = response.data.result.brand.name;
                        this.payload.opbygning = response.data.result.subcategory === null ? 0 : response.data.result.subcategory.id;
                        this.payload.currency_id = response.data.result.currency_id;
                        this.payload.year = response.data.result.year;
                        this.payload.mileage = response.data.result.mileage;
                        this.payload.weight = response.data.result.weight;
                        this.payload.model = response.data.result.model;
                        this.payload.stelnr = response.data.result.stelnr;
                        this.payload.aksel = response.data.result.aksel;
                        this.payload.refnr = response.data.result.refnr;
                        this.payload.price = response.data.result.original_price;
                        this.payload.date_registered = response.data.result.date_registered;
                        this.payload.description = response.data.result.description;
                        this.payload.paid = response.data.result.paid;
                        this.payload.status = this.status.options.find(x => x.id === response.data.result.active).value;
                        this.payload.details = response.data.result.details.map(item => {
                            let currObj = {
                                category: item.category_details.name,
                                ad_details: item.advertisment_details
                            }
                            return currObj;
                        });
                        this.images = response.data.result.images.map(x => x.image_url);
                        this.payload.images = response.data.result.images.map(x => x.image_url);
                        this.payload.video_url = response.data.result.video_url;
                    }
                }).catch(e => {
                    console.log(e);
                })
            },
            async getDealers() {
                await axios.post('/api/dealerList')
                    .then((response) => {
                        this.dealers.options = response.data.result;
                    })
                    .catch((reason) => {
                        this.error = reason;
                    });
            },
            async getCategories() {
                await axios.post('/api/groupAds').then(response => {
                    if (response.data.success) {
                        this.category.options = response.data.result.categories;
                    }
                }).catch(e => {
                    console.log(e);
                })
            },
            dealerChange(e){
                this.dealers.selected = e;
                this.payload.user_id = this.dealers.options.find(x => x.value === e).id;
            },
            categoryChange(e) {
                this.category.selected = e;
                this.payload.category_id = this.category.options.find(x => x.value === e).id;
            },
            async getSubCategories() {
                await axios.post('/api/subcategories').then(response => {
                    if (response.data.success) {
                        this.subcategory.options = response.data.result;
                    }
                }).catch(e => {
                    console.log(e);
                })
            },
            subCategoryChange(e) {
                this.subcategory.selected = e;
                this.payload.opbygning = this.subcategory.options.find(x => x.value === e).id;
            },
            async getBrands() {
                await axios.post('/api/brands').then(response => {
                    if (response.data.success) {
                        this.brand.options = response.data.result;
                    }
                }).catch(e => {
                    console.log(e);
                })
            },
            brandChange(e) {
                this.brand.selected = e;
                this.payload.brand = e;
            },
            async getCurrencies() {
                await axios.post('/api/currencies').then(response => {
                    if (response.data.success) {
                        this.currency.options = response.data.result;
                    }
                }).catch(e => {
                    console.log(e);
                })
            },
            currencyChange(e) {
                this.currency.selected = e;
                this.payload.currency_id = this.currency.options.find(x => x.value === e).id;
            },
            statusChange(e) {
                this.status.selected = e;
                this.payload.status = this.status.options.find(x => x.value === e).id;
            },
            async save() {
                let that = this;
                await this.$store.dispatch('global/setLoading', true);
                await axios
                    .post("/api/dealer/ads/save", this.payload)
                    .then(async (response) => {
                        if (response.data.success) {
                            this.payload.id = response.data.result.id;

                            if (this.payload.stateImages.length > 0) {
                                await that
                                    .uploadImages(response.data.result.id)
                                    .then(async () => {
                                        await this.saveImages(response.data.result.id);
                                        this.$toast.open({
                                            message:
                                                `<h2>Success!</h2> <p>${response.data.message}</p>`,
                                            type: "success",
                                            position: "top-right",
                                        });
                                        this.payload.stateImages = [];
                                    }).catch(async e => {
                                        await this.$toast.open({
                                            message:
                                                `<h2>Error !</h2> <p>${e}</p>`,
                                            type: "error",
                                            position: "top-right",
                                        });
                                    });
                            } else {
                                await this.saveImages(response.data.result.id);
                                await this.$toast.open({
                                    message:
                                        `<h2>Success!</h2> <p>${response.data.message}</p>`,
                                    type: "success",
                                    position: "top-right",
                                });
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
                await this.$store.dispatch('global/setLoading', false);
            },
            async uploadImages(id) {
                return new Promise((resolve, reject) => {
                    let that = this;

                    this.payload.stateImages.forEach(async function (file, index, array) {
                        await axios.get("/sanctum/csrf-cookie").then(async (response) => {
                            await Vapor.store(file, {
                                headers: {
                                    "Access-Control-Allow-Origin": "*",
                                    Authorization: `Bearer ${that.token}`,
                                    "Content-Type": `application/json`,
                                },
                                visibility: "public-read",
                                progress: (progress) => {
                                    console.log(Math.round(progress * 100));
                                },
                            }).then(async (response) => {
                                await that.uploadFile(id, response.key);
                            });
                        });

                        if (index === array.length - 1) resolve();
                    });
                });

            },
            async uploadFile(id, key) {
                await axios
                    .post("/api/uploadFile", {
                        key: key,
                        path: "upload/advertisements/images/" + id,
                    })
                    .then(async (response) => {
                        if (response.data.success) {
                            this.payload.images.push(response.data.result.path);
                        }
                    });
            },
            async saveImages(id) {

                await axios
                    .post("/api/dealer/ads/save_image", {
                        advertisementId: id,
                        imagePaths: this.payload.images,
                    })
                    .then((response) => {
                        if (response.data.success) {
                            console.log("successfully save image");
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        this.$toast.open({
                            message:
                                `<h2>Error !</h2> <p>${e}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    });
            },
        },
        computed: {
            ...mapGetters({
                advertisementPayload: 'advertisement/payload',
                token: "auth/token",
            })
        }
    }
</script>

<style >
    #editor{
        height: 350px;
    }
    .ql-container{
        background-color: rgba(229, 231, 235, var(--tw-bg-opacity));
    }
</style>