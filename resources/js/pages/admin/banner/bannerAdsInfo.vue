<template>
    <div class="flex flex-col w-full">
        <div class="grid grid-cols-2 flex">

            <panel
                    title="Image"
                    wrapper-class="col-span-1 mr-3"
                    content-class="flex h-full justify-center items-center"
                    title-class="flex w-full justify-center"
            >

                <image-uploader :value="images" @input="getFiles" :single="true"/>

            </panel>


            <panel
                    title="Information"
                    wrapper-class="col-span-1 ml-3"
                    title-class="flex w-full justify-center"
            >
                <form>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div class="col-span-1 lg:col-span-2">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div class="col-span-1">
                                    <Input
                                            type="text"
                                            id="txtView"
                                            v-model="form.view"
                                            label="Views"
                                            wrapper-class="mb-5"
                                            :disabled="true"
                                    />
                                </div>

                                <div class="col-span-1">
                                    <Input type="text"
                                           id="txtOrder"
                                           v-model="form.clicked"
                                           label="Clicked"
                                           wrapper-class="mb-5"
                                           :disabled="true"
                                    />
                                </div>
                            </div>
                        </div>
                        <div class="cols-span-1 lg:col-span-2">
                            <Select id="ddlDealer"
                                    @getValue="dealerChange"
                                    v-model="dealers.selected"
                                    :options="dealers.options"
                                    label="Dealer"/>
                        </div>


                        <div class="col-span-1 lg:col-span-2">
                            <Input
                                    type="text"
                                    id="txtLimit"
                                    v-model="form.limit"
                                    :error="form.errors().has('limit')"
                                    :message="form.errors().get('limit')"
                                    label="Limit"
                                    wrapper-class="mb-5"
                                    @input="resetView"
                            />

                        </div>

                        <div class="col-span-1 lg:col-span-2">
                            <Input type="text"
                                   id="txtName"
                                   v-model="form.name"
                                   :error="form.errors().has('name')"
                                   :message="form.errors().get('name')"
                                   label="Name"
                                   wrapper-class="mb-5"
                            />
                        </div>

                        <div class="cols-span-1 lg:col-span-2">
                            <Input
                                    type="text"
                                    id="txtBannerLink"
                                    v-model="form.bannerLink"
                                    :error="form.errors().has('bannerLink')"
                                    :message="form.errors().get('bannerLink')"
                                    label="Banner Link"
                                    wrapper-class="mb-5"
                            />
                        </div>

                        <div class="col-span-1">
                            <Input type="date"
                                   id="txtStartDate"
                                   v-model="form.start_date"
                                   :error="form.errors().has('start_date')"
                                   :message="form.errors().get('start_date')"
                                   label="Start Date"
                                   wrapper-class="mb-5"
                            />
                        </div>

                        <div class="col-span-1">
                            <Input type="date"
                                   id="txtEndDate"
                                   v-model="form.end_date"
                                   :error="form.errors().has('end_date')"
                                   :message="form.errors().get('end_date')"
                                   label="End Date"
                                   wrapper-class="mb-5"
                            />
                        </div>


                        <div class=" col-span-1">
                            <Select
                                    id="txtPosition"
                                    wrapper-class="w-full mr-2 pb-10"
                                    label="Banner position"
                                    v-model="bannerPosition.selected"
                                    :options="bannerPosition.options"
                                    @getValue="setPosition"
                            />
                        </div>

                        <div class=" col-span-1">
                            <Select
                                    id="txtActive"
                                    wrapper-class="w-full mr-2 pb-10"
                                    label="Active"
                                    v-model="active.selected"
                                    :options="active.options"
                                    :error="form.errors().has('active')"
                                    :message="form.errors().get('active')"
                                    @getValue="setStatus"
                            />
                        </div>
                    </div>



                </form>
            </panel>
        </div>

        <div class="col-span-2 mt-10 flex w-full">
            <div class="flex justify-end w-full">
                <ButtonRed :handle-click="back" extra-css="mt-3 mr-3">Cancel</ButtonRed>
                <ButtonBlue :handle-click="save" extra-css="mt-3">Save</ButtonBlue>
            </div>
        </div>
    </div>

</template>

<script>
    import TableList from "../../../components/Table/TableList";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import Pagination from "../../../components/Pagination";
    import Input from "../components/Input";
    import Select from "../components/Select";
    import form from "vuejs-form";
    import ImageUploader from "../../../components/Fields/ImageUploader";
    import {mapGetters} from "vuex";
    import Panel from "../../../components/Panel";

    export default {
        name: "bannerAdsInfo",
        components: {
            Panel,
            ImageUploader,
            Input,
            Pagination,
            ButtonRed,
            ButtonBlue,
            TableList,
            Select,
        },
        data() {
            return {
                imageChanged: false,
                images: [],
                forUpload: [],
                name: "",
                file:null,
                form: form({
                    id: this.$route.params.id ? this.$route.params.id  : 0,
                    userId: "",
                    limit: 0,
                    position_id: 1,
                    name:"",
                    bannerUrl: "",
                    start_date:"",
                    end_date:"",
                    clicked: 0,
                    view: 0,
                    active:true,
                    bannerLink:""
                })
                .rules({
                    limit: "required",
                    name: "required",
                    start_date: "required",
                    end_date:"required",
                    bannerLink:"required"
                })
                .messages({
                    "limit.required": "Limit is required!",
                    "name.required": "Name is required!",
                    "start_date.required": "Start Date is required!",
                    "end_date.required": "End Date is required!",
                    "bannerLink.required": "Banner link is required!"
                }),
                bannerPosition:{
                    selected: '',
                    options: []
                },
                dealers:{
                    selected: '',
                    options: []
                },
                active:{
                    selected:'',
                    options: [
                        {id: true, value: 'Active'},
                        {id: false, value: 'Inactive'}
                    ]
                }
            };
        },
        async mounted() {
            // await this.$store.dispatch('global/setLoading', true);
            await this.getBannerPositions();
            await this.getDealers();
            if (this.form.id > 0) {
                await this.getBannerInfo();
            }else{
                this.active.selected = this.active.options.find(x => x.id === true).value;
            }
            await this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async getBannerInfo() {
                await axios
                    .post("/api/admin/bannerAds", {id: this.form.id})
                    .then((response) => {
                        if (response.data.success) {
                            this.images = [];
                            this.form.id = response.data.result.id;
                            this.form.name = response.data.result.name;
                            this.form.limit = response.data.result.limit;
                            this.form.start_date = response.data.result.start_date;
                            this.form.end_date = response.data.result.expiry_date;
                            this.form.view = response.data.result.view_count;
                            this.form.clicked = response.data.result.clicked;
                            this.form.bannerUrl = response.data.result.banner_url;
                            this.form.bannerLink = response.data.result.banner_link;

                            this.form.position_id = response.data.result.position_id;
                            this.bannerPosition.selected = this.bannerPosition.options.find(x => x.id === response.data.result.position_id).value;

                            this.form.userId = response.data.result.user_id;
                            this.dealers.selected = this.dealers.options.find(x => x.id === response.data.result.user_id).value;
                            this.active.selected = this.active.options.find(x => x.id === response.data.result.active).value;
                            this.images.push(response.data.result.banner_url)
                        } else {
                            this.$toast.open({
                                message: `<h2>Error!</h2> <p>${response.data.message}</p>`,
                                type: "error",
                                position: "top-right",
                            });
                        }
                    })
                    .catch((e) => {
                        this.$toast.open({
                            message: `<h2>Error!</h2> <p>${e}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    });
            },
            async getBannerPositions() {
                await axios
                    .post("/api/admin/bannerPositions")
                    .then((response) => {
                        if (response.data.success) {
                            this.bannerPosition.options = response.data.result;
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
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
            getFiles(e) {
                // this.forUpload = [];
                // this.forUpload.push(e[0]);
                this.images = [];
                this.file = e[0];
            },
            dealerChange(e){
                this.form.userId = e;
            },
            back() {
                this.$router.push({
                    name: "admin.bannerAdsList",
                });
            },
            async storeBanner(id) {
                let that = this;
                return new Promise(async (resolve, reject) => {
                    await axios.get("/sanctum/csrf-cookie").then(async (response) => {
                        await Vapor.store(this.forUpload[0], {
                            headers: {
                                "Access-Control-Allow-Origin": "*",
                                Authorization: `Bearer ${that.token}`,
                                "Content-Type": `application/json`,
                            },
                            visibility: "public-read",
                            progress: (progress) => {
                                console.log(Math.round(progress * 100));
                            },
                        })
                            .then(async (response) => {
                                await that.uploadFile(id, response.key).then(() => {
                                    resolve();
                                });
                            })
                            .catch(async (e) => {
                                await this.$store.dispatch("global/setLoading", false);
                            });
                    });
                });
            },
            async uploadFile(id, key) {
                await axios
                    .post("/api/uploadFile", {
                        key: key,
                        path: "upload/dealer/banner/" + id,
                    })
                    .then(async (response) => {
                        if (response.data.success) {
                            this.form.bannerUrl = response.data.result.path;
                        }
                    });
            },
            async saveBanner() {
                if (!this.form.validate().errors().any()) {
                    await axios
                        .post("/api/admin/saveBanner", this.form.all())
                        .then(async (response) => {
                            if (response.data.success) {
                                this.$toast.open({
                                    message: `<h2>Success!</h2> <p>${response.data.message}</p>`,
                                    type: "success",
                                    position: "top-right",
                                });
                                this.$router.push({
                                    name: "admin.bannerAdsDetails",
                                    params: {userId: this.form.userId},
                                });
                            } else {
                                this.$toast.open({
                                    message: `<h2>Error!</h2> <p>${response.data.message}</p>`,
                                    type: "error",
                                    position: "top-right",
                                });
                            }
                        });
                } else {
                    window.scrollTo(0, 0);
                }
            },
            setPosition(e) {
                this.form.position_id = e;
            },
            setStatus(e) {
                this.form.active = e;
            },
            resetView() {
                this.form.view = 0;
            },
            // async save() {
            //     this.form.order = this.adPosition.selected == "Side" ? 1 : 0;
            //     await this.$store.dispatch("global/setLoading", true);
            //     if (this.forUpload.length > 0) {
            //         await this.storeBanner(this.form.userId)
            //             .then(async () => {
            //                 await this.saveBanner();
            //             })
            //             .catch((e) => {
            //                 this.$toast.open({
            //                     message: `<h2>Error!</h2> <p>${e}</p>`,
            //                     type: "error",
            //                     position: "top-right",
            //                 });
            //             });
            //     } else {
            //         await this.saveBanner();
            //     }
            //     await this.$store.dispatch("global/setLoading", false);
            // },
            async save() {
                if (!this.form.validate().errors().any()) {
                    this.$store.dispatch('global/setLoading', true);
                    let formData = this.getFormData();

                    formData.append('image', this.file)
                    await axios
                        .post("/api/admin/saveBanner", formData)
                        .then(async (response) => {
                            if (response.data.success) {
                                this.form.id = response.data.result.id;
                                this.$toast.open({
                                    message: `<h2>Success!</h2> <p>${response.data.message}</p>`,
                                    type: "success",
                                    position: "top-right",
                                });
                            } else {
                                this.$toast.open({
                                    message: `<h2>Error!</h2> <p>${response.data.message}</p>`,
                                    type: "error",
                                    position: "top-right",
                                });
                            }
                        });
                    this.$store.dispatch('global/setLoading', false);
                } else {
                    window.scrollTo(0, 0);
                }
            },
            getFormData(){

                let formData = new FormData();
                for (let key in this.form.all() ) {
                    if(this.form[key] === 'null')
                        formData.append(key, '');
                    else
                        formData.append(key, this.form[key]);
                }
                return formData;
            },
        },
        computed: mapGetters({
            token: "auth/token",
        }),
    };
</script>

<style scoped>
</style>