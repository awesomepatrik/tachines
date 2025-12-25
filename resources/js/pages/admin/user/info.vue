<template>
    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">

        <panel title="Personal Information" wrapper-class="col-span-1 lg:col-span-12">
            <form>
                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Last Name </span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtLastName"
                                   v-model="form.lastName"
                                   :error="form.errors().has('lastName')"
                                   :message="form.errors().get('lastName')"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> First Name </span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtFirstName"
                                   v-model="form.firstName"
                                   :error="form.errors().has('firstName')"
                                   :message="form.errors().get('firstName')"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Email </span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtEmail"
                                   v-model="form.email"
                                   :error="form.errors().has('email')"
                                   :message="form.errors().get('email')"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Company Name </span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtCompanyName" v-model="form.companyName"/>
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Contact</span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtContact" v-model="form.phone"/>
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Address </span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtAddress"
                                   v-model="form.address"
                                   :error="form.errors().has('address')"
                                   :message="form.errors().get('address')"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Website </span>
                        </div>
                        <div class="col-span-1 lg:col-span-10">
                            <Input type="text" id="txtWebsite" v-model="form.website"/>
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Country </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Select id="ddlCountry" @input="countryChange" v-model="country.selected"
                                    :options="country.options" label=""/>
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-2">
                            <span class="text-md tracking-wide"> Status </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Select id="ddlStatus" @input="statusChange" v-model="status.selected"
                                    :options="status.options" label=""/>
                        </div>
                    </div>
                </div>
            </form>

            <div class="col-span-1 lg:col-span-12 mb-2 items-center mt-5 xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                    <div class="col-span-1 lg:col-span-2">
                        <span class="text-md tracking-wide"> Photo </span>
                    </div>
                    <div class="col-span-1 lg:col-span-10">
                        <single-image-uploader
                                @input="upateImages"
                                @remove="removeImage"
                                v-model="image"
                        />
                    </div>
                </div>
            </div>
        </panel>
        <div class="col-span-1 lg:col-span-12 xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
            <div class="flex justify-end mt-3">
                <ButtonRed to="/admin/users" extra-css="mr-3">Cancel</ButtonRed>
                <ButtonBlue :handle-click="save">Save</ButtonBlue>
            </div>
        </div>
    </div>
</template>

<script>
    import Input from "../../../components/Fields/Input";
    import Select from "../../../components/Fields/Select";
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
                country: {
                    selected: '',
                    options: [],
                },
                form: form({
                    slug: this.$route.params.slug,
                    lastName: '',
                    firstName: '',
                    companyName: '',
                    email: '',
                    phone: '',
                    address: '',
                    country_id: '',
                    type: 2,
                    website: '',
                    photo: '',
                    status:true
                }).rules({
                    lastName: 'required',
                    firstName: 'required',
                    email: 'required',
                    address: 'required',

                }).messages({
                    'lastName.required': 'Last Name is required!',
                    'firstName.required': 'First Name is required!',
                    'email.required': 'Email is required!',
                    'address.required': 'Address is required!'
                }),
                image:[],
                status:{
                    selected:'Active',
                    options :[
                        {id:true, value:'Active'},
                        {id:false, value:'Inactive'}
                    ]
                },
                forUpload: null,
            }
        },
        async mounted() {
            // await this.$store.dispatch('global/setLoading', true);
            await this.getCountries();
            await this.getUserDetails();
            await this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            countryChange(e) {
                this.country.selected = e;
                this.form.country_id = this.country.options.find(x => x.value === e).id;
            },
            statusChange(e) {
                this.status.selected = e;
                this.form.status = this.status.options.find(x => x.value === e).id;
            },
            upateImages(e) {
                this.forUpload = e[0];
            },
            removeImage(e) {
            },
            async getCountries(){
                await axios.post('/api/countries').then(response =>{
                    if(response.data.success){
                        this.country.options = response.data.result
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e => {
                    console.log(e);
                })
            },
            async getUserDetails() {
                await axios.post('/api/users', {slug: this.form.slug}).then(response => {
                    if (response.data.success) {
                        this.country.selected = response.data.result.country === null ? '' :response.data.result.country.name;
                        this.status.selected = this.status.options.find(x => x.id === response.data.result.active).value;
                        this.form.lastName = response.data.result.last_name;
                        this.form.firstName = response.data.result.first_name;
                        this.form.companyName = response.data.result.company_name;
                        this.form.email = response.data.result.email;
                        this.form.phone = response.data.result.phone;
                        this.form.address = response.data.result.address;
                        this.form.website = response.data.result.website;
                        this.form.status = response.data.result.active;
                        this.form.photo = response.data.result.photo_url;
                        this.image.push(response.data.result.photo_url)
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e => {
                    console.log(e)
                })
            },
            async save() {
                if(!this.form.validate().errors().any()){
                    await this.$store.dispatch('global/setLoading', true);

                    if(this.forUpload !== null){
                        let userId = this.form.slug.split('-')[this.form.slug.split('-').length -1];

                        await this.uploadImage(userId).then(async() =>{
                            await this.saveUser();

                        }).catch(async e =>{
                            await this.$store.dispatch('global/setLoading',false);
                        });

                    }else{
                        await this.saveUser();
                    }
                    await this.$store.dispatch('global/setLoading',false);
                }else{
                    window.scrollTo(0,0);
                }

            },
            async saveUser(){
                this.form.phone = this.form.phone.trim();
                await axios.post('/api/updateUser',this.form.all()).then(async response =>{
                    if(response.data.success){
                        this.$toast.open({
                            message:
                                `<h2>Success!</h2> <p>${response.data.message}</p>`,
                            type: "success",
                            position: "top-right",
                        });
                    }else{
                        this.$toast.open({
                            message:
                                `<h2>Error!</h2> <p>${response.data.message}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    }
                }).catch(e =>{
                    this.$toast.open({
                        message:
                            `<h2>Error!</h2> <p>${e}</p>`,
                        type: "error",
                        position: "top-right",
                    });
                });
            },
            async uploadFile(id, key) {
                await axios
                    .post("/api/uploadFile", {
                        key: key,
                        path: "upload/user/profile/" + id,
                    })
                    .then(async (response) => {
                        if (response.data.success) {
                            console.log("successfully upload file");
                            this.form.photo = response.data.result.path
                        }
                    });
            },
            async uploadImage(id) {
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
                            await that.uploadFile(id, response.key);
                            resolve();
                        });
                    });

                });
            },
        },
        computed:{
            ...mapGetters({
                token: "auth/token"
            })
        }

    }
</script>

<style scoped>

</style>