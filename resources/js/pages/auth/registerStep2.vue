<template>
    <div class="bg-white mb-20 flex flex-col">
        <h1 class="max-auto text-center text-3xl font-bold pt-16 pb-10 mb-2">
            {{$t('create_user_on_tachines')}}
        </h1>
        <div class="flex flex-row mx-auto">
            <div class="bg-blue-400 block w-14 text-center rounded-full">
                <label class=" text-4xl text-white  mt-2">
                    1
                </label>
            </div>
            <div class="ml-8 bg-blue-700 block w-14 text-center rounded-full">
                <label class=" text-4xl text-white  mt-2">
                    2
                </label>
            </div>
        </div>
        <div class="w-2/4 mx-auto">
            <form>
                <Input
                        :label="$t('last_name')"
                        v-model="registerUser.lastName"
                        :error="form.errors().has('lastName')"
                        :message="form.errors().get('lastName')"
                        wrapper-class="mb-3"
                        id="field-lastName"
                />

                <Input
                        :label="$t('first_name')"
                        v-model="registerUser.firstName"
                        :error="form.errors().has('firstName')"
                        :message="form.errors().get('firstName')"
                        wrapper-class="mb-3"
                        id="field-firstName"
                />

                <Input
                        :label="$t('company_name')"
                        v-model="registerUser.companyName"
                        :error="form.errors().has('companyName')"
                        :message="form.errors().get('companyName')"
                        wrapper-class="mb-3"
                        id="field-companyName"
                />

                <Input
                        :label="$t('address')"
                        id="field-address"
                        v-model="registerUser.address"
                        wrapper-class="mb-3"
                        :error="form.errors().has('address')"
                        :message="form.errors().get('address')"
                />

                <select-field
                        :label="$t('country')"
                        id="ddlCountry"
                        :options="country.options"
                        v-model="country.selected"
                        wrapper-class="mb-3"
                        v-on:input="updateCountry"
                        :disabled="true"
                >
                </select-field>

                <Input
                        :label="$t('website')"
                        v-model="registerUser.website"
                        wrapper-class="mb-3"
                        id="field-website"
                />

                <image-uploader @input="onFileChange" :value="images"></image-uploader>

                <div class="w-full flex justify-center my-5">
                    <button-blue
                            :handleClick="back"
                            extra-css="mr-3 border-0 rounded-none"
                    >
                        {{$t('back')}}
                    </button-blue
                    >
                    <button-blue
                            :handleClick="register"
                            extra-css="ml-3 border-0 rounded-none"
                    >
                        {{$t('create_new_user')}}
                    </button-blue
                    >
                </div>
            </form>
        </div>
    </div>
</template>

<script>
    import Input from "../../components/Fields/Input";
    import ButtonBlue from "../../components/Button/ButtonBlue";
    import form from "vuejs-form";
    import SelectField from "../../components/Fields/Select";
    import ImageUploader from "../../components/Fields/ImageUploader";
    import {mapGetters} from "vuex";

    export default {
        name: "register",
        middleware: "guest",
        layout:"basic",
        components: {
            ImageUploader,
            SelectField,
            Input,
            ButtonBlue
        },
        data: () => ({
            images: [],
            form: form({
                lastName: "",
                firstName: "",
                email: "",
                companyName: "",
                password: "",
                password_confirmation: "",
                phone: "",
                address: "",
                country_id: 1,
                type: 1,
                website: "",
                photo: "",
                device_name: ""
            })
                .rules({
                    lastName: "required",
                    firstName: "required"
                })
                .messages({
                    "lastName.required": "Last Name is required!",
                    "firstName.required": "First Name is required!"
                }),
            country: {
                selected: "Denmark",
                options: []
            },
            mustVerifyEmail: false
        }),
        async mounted() {
            await this.countries();
            this.form.lastName = this.registerUser.lastName;
            this.form.firstName = this.registerUser.firstName;
            this.form.email = this.registerUser.email;
            this.form.companyName = this.registerUser.companyName;
            this.form.address = this.registerUser.address;
            this.form.password = this.registerUser.password;
            this.form.password_confirmation = this.registerUser.password_confirmation;
            this.form.phone = this.registerUser.phone;
            this.form.phone_code = this.registerUser.phone_code;
            this.form.type = this.registerUser.type;
            this.form.website = this.registerUser.website;
            this.form.photo = this.registerUser.photo;
            this.form.device_name = this.registerUser.device_name;
            this.form.country_id = this.registerUser.country_id;
            this.country.selected = this.country.options.find(
                item => item.id === this.registerUser.country_id
            ).value;
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            updateCountry(e) {
                this.form.country_id = this.country.options.find(x => x.value === e).id;
            },
            onFileChange(e) {
                this.images = [];
                this.images.push(e[e.length - 1]);
            },
            getFormData() {
                let formData = new FormData();
                for (let key in this.form.all()) {
                    if (this.form[key] === "null") formData.append(key, "");
                    else formData.append(key, this.form[key]);
                }
                return formData;
            },
            async countries() {
                await axios
                    .post("/api/countries")
                    .then(response => {
                        this.country.options = response.data.result;
                    })
                    .catch(reason => {
                        this.error = reason;
                    });
            },
            async uploadProfile(id = 0) {
                await Vapor.store(this.images[0], {
                    visibility: "public-read",
                    headers: {
                        Authorization: `Bearer ${this.currentToken}`,
                        "Content-Type": `application/json`
                    },
                    progress: progress => {
                        // console.log(Math.round(progress * 100));
                    }
                }).then(async response => {
                    await axios({
                        method: "post",
                        url: "/api/uploadProfile",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        data: JSON.stringify({
                            filter: {
                                key: response.key,
                                user_id: id
                            }
                        })
                    }).then(async response => {
                        if (response.data.success) {
                            console.log(response.data.result);
                            console.log("upload successfully");
                        }
                    });
                });
            },
            async back() {
                await this.$store.dispatch("auth/updateRegisterUser", this.form.all());
                this.$router.push({name: "register"});
            },
            async register() {
                this.form.lastName = this.registerUser.lastName;
                this.form.firstName = this.registerUser.firstName;
                this.form.email = this.registerUser.email;
                this.form.companyName = this.registerUser.companyName;
                this.form.address = this.registerUser.address;
                this.form.password = this.registerUser.password;
                this.form.password_confirmation = this.registerUser.password_confirmation;
                this.form.phone = this.registerUser.phone;
                this.form.type = this.registerUser.type;
                this.form.website = this.registerUser.website;
                this.form.photo = this.registerUser.photo;
                this.form.device_name = this.registerUser.device_name;
                this.form.country_id = this.registerUser.country_id;
                this.country.selected = this.country.options.find(
                    item => item.id === this.registerUser.country_id
                ).value;

                if (
                    !this.form
                        .validate()
                        .errors()
                        .any()
                ) {
                    this.form.device_name = this.form.email;

                    await this.$store.dispatch("global/setLoading", true);

                    let res = await axios
                        .post("/api/register", this.form.all())
                        .catch(e => {
                            this.$toast.open({
                                message: "<h2>Error!</h2> <p>" + e + "</p> ",
                                type: "error",
                                position: "top-right"
                            });
                            this.$store.dispatch("global/setLoading", false);
                            return false;
                        });
                    const data = res.data;

                    if (data.status) {
                        this.mustVerifyEmail = true;
                    } else if (data.success === false) {
                        this.$toast.open({
                            message: "<h2>Error !</h2> <p>" + data.message + "</p> ",
                            type: "error",
                            position: "top-right"
                        });

                        this.$store.dispatch("global/setLoading", false);
                        return false;
                    } else {
                        if (data.success) {
                            await axios.get("/sanctum/csrf-cookie").then(async response => {
                                await axios
                                    .post("/api/login", this.form.all())
                                    .then(async response => {
                                        const {
                                            data: {token}
                                        } = response;
                                        // Save the token.
                                        await this.$store.dispatch("auth/saveToken", {token});

                                        // Update the user.
                                        await this.$store.dispatch("auth/updateUser", {
                                            user: data.result
                                        });

                                        if (this.images.length > 0) {
                                            await this.uploadProfile(data.id);
                                        }

                                        await this.$store.dispatch("global/setLoading", false);

                                        // Redirect home.
                                        if (
                                            this.currentUser.user_type.id === 1 ||
                                            this.currentUser.user_type.type === "Buyer"
                                        ) {
                                            this.$router.push({name: "dashboard.index"});
                                        } else if (
                                            this.currentUser.user_type.id === 2 ||
                                            this.currentUser.user_type.type === "Dealer"
                                        ) {
                                            this.$router.push({name: "dashboard.index"});
                                        }

                                        await this.$store.dispatch("auth/resetRegisterUser");
                                    })
                                    .catch(async reason => {
                                        await this.$store.dispatch("global/setLoading", false);
                                        console.log(reason);
                                    });
                            });
                        } else {
                            await this.$store.dispatch("global/setLoading", false);
                            console.log(data.result);
                        }
                    }
                } else {
                    window.scrollTo(0, 0);
                }
            }
        },
        computed: {
            currentUser() {
                return this.$store.state.auth.user;
            },
            currentToken() {
                return this.$store.state.auth.token;
            },
            ...mapGetters({
                registerUser: "auth/registerUser"
            })
        }
    };
</script>
