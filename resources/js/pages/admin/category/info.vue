<template>
    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
        <panel title="Category Information" wrapper-class="col-span-1 lg:col-span-12">
            <form>
                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-sm font-bold text-gray-600 tracking-wide"> ID </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Input type="text" id="txtId"
                                   v-model="form.id"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-4">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-sm font-bold text-gray-600  tracking-wide"> Parent Category</span>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <Select id="ddlParent" @getValue="setParentCategory"
                                    v-model="parent.selected"
                                    :options="parent.options"
                                    :disabled="disabledParent"
                                    label=""/>
                        </div>
                        <div class="col-span-1 justify-center items-center">

                            <input type="checkbox" v-model="isParent" @change="setParent"/>
                            Is Parent?
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-sm font-bold text-gray-600  tracking-wide">Category </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Input type="text" id="txtCategory"
                                   v-model="form.name"
                                   :error="form.errors().has('name')"
                                   :message="form.errors().get('name')"
                            />
                        </div>
                    </div>
                </div>


                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-sm font-bold text-gray-600 tracking-wide"> Order </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Input type="number" id="txtOrder"
                                   v-model="form.order"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-sm font-bold text-gray-600  tracking-wide"> Status </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Select id="ddlStatus"
                                    @input="statusChange"
                                    v-model="status.selected"
                                    :options="status.options" label=""/>
                        </div>
                    </div>
                </div>
            </form>

            <div class="col-span-1 lg:col-span-12 mb-2 items-center mt-5 xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                    <div class="col-span-1 lg:col-span-2">
                        <span class="text-sm font-bold text-gray-600 tracking-wide"> Photo </span>
                    </div>
                    <div class="col-span-1 lg:col-span-10">
                        <single-image-uploader
                                @input="upateImages"
                                @remove="removeImage"
                                :value="image"
                        />
                    </div>
                </div>
            </div>
        </panel>
        <div class="col-span-1 lg:col-span-12 xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
            <div class="flex justify-end mt-3">
                <ButtonRed to="/admin/categories" extra-css="mr-3">Cancel</ButtonRed>
                <ButtonBlue :handle-click="save">Save</ButtonBlue>
            </div>
        </div>
    </div>
</template>

<script>
    import Input from "../components/Input";
    import Select from "../components/Select";
    import ImageUploader from "../../../components/Fields/ImageUploader";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import SingleImageUploader from "../../../components/Fields/SingleImageUploader";
    import {mapGetters} from 'vuex';
    import form from 'vuejs-form';
    import Panel from "../../../components/Panel";

    export default {
        name: "info",
        components: {Panel, SingleImageUploader, ButtonBlue, ButtonRed, ImageUploader, Select, Input},
        data() {
            return {
                form: form({
                    id: this.$route.params.id,
                    name: '',
                    parent_id: null,
                    status: true,
                    order: null,
                    image: ''
                }).rules({
                    name: 'required',
                }).messages({
                    'name.required': 'Category is required!'
                }),
                status: {
                    selected: 'Active',
                    options: [
                        {id: true, value: 'Active'},
                        {id: false, value: 'Inactive'}
                    ]
                },
                parent: {
                    selected: '',
                    options: []
                },
                forUpload: null,
                image: [],
                isParent: false,
                disabledParent: false,
            }
        },
        async mounted() {
            // await this.$store.dispatch('global/setLoading', true);
            await this.getCategories();
            if (this.$route.params.id) {
                await this.getCategoryInfo();
            }
            await this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            statusChange(e) {
                this.status.selected = e;
                this.form.status = this.status.options.find(x => x.value === e).id;
            },
            upateImages(e) {
                this.forUpload = e[0];
            },
            removeImage(e) {
            },
            async getCategoryInfo() {
                await axios.post('/api/admin/categories', {id: this.form.id}).then(response => {
                    if (response.data.success) {
                        this.category_id = response.data.id;
                        this.form.name = response.data.result.name;
                        this.status.selected = this.status.options.find(x => x.id === response.data.result.active).value;
                        this.form.order = response.data.result.order;


                        if (response.data.result.parent_id !== null) {
                            this.parent.selected = this.parent.options.find(x => x.id === response.data.result.parent_id).value;
                            this.form.parent_id = response.data.result.parent_id;
                        } else {
                            this.disabledParent = true;
                            this.isParent = true;
                        }
                        if (response.data.result.image !== null) {
                            this.image.push(response.data.result.image);
                        }
                    } else {
                        console.log(response.data.message);
                    }
                }).catch(e => {
                    console.log(e)
                })
            },
            async save() {
                if (!this.form.validate().errors().any()) {
                    await this.$store.dispatch('global/setLoading', true);
                    if (this.forUpload !== null) {

                        await this.uploadImage().then(async () => {
                            await this.saveCategory();

                        }).catch(async e => {
                            await this.$store.dispatch('global/setLoading', false);
                        });

                    } else {
                        await this.saveCategory();
                    }
                    await this.$store.dispatch('global/setLoading', false);
                } else {
                    window.scrollTo(0, 0);
                }

            },
            async getCategories() {
                await axios.post('/api/categories', {include_all: false}).then(response => {
                    if (response.data.success) {
                        this.parent.options = response.data.result
                    } else {
                        console.log(response.data.message)
                    }
                }).catch(e => {
                    console.log(e)
                })
            },
            setParent(e) {
                this.parent.selected = '';
                if (this.isParent === false) {

                    this.disabledParent = false;
                } else {
                    this.form.parent_id = null;
                    this.disabledParent = true;
                }
            },
            setParentCategory(e) {
                this.form.parent_id = e;
            },
            async saveCategory() {
                await axios.post('/api/admin/categories/save', this.form.all()).then(async response => {
                    if (response.data.success) {
                        this.form.id = response.data.result.id;
                        this.forUpload = null;
                        this.$toast.open({
                            message:
                                `<h2>Success!</h2> <p>${response.data.message}</p>`,
                            type: "success",
                            position: "top-right",
                        });
                    } else {
                        this.$toast.open({
                            message:
                                `<h2>Error!</h2> <p>${response.data.message}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    }
                }).catch(e => {
                    this.$toast.open({
                        message:
                            `<h2>Error!</h2> <p>${e}</p>`,
                        type: "error",
                        position: "top-right",
                    });
                });
            },
            async uploadFile(key) {
                await axios
                    .post("/api/uploadFile", {
                        key: key,
                        path: "upload/category/images",
                    })
                    .then(async (response) => {
                        if (response.data.success) {
                            console.log("successfully upload file");
                            this.form.image = response.data.result.path
                        }
                    });
            },
            async uploadImage() {
                return new Promise(async (resolve, reject) => {
                    let that = this;
                    await axios.get("/sanctum/csrf-cookie").then(async (response) => {
                        await Vapor.store(this.forUpload, {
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
                            await that.uploadFile(response.key);
                            resolve();
                        });
                    });

                });
            },
        },
        computed: {
            ...mapGetters({
                token: "auth/token"
            })
        }

    }
</script>

<style scoped>

</style>