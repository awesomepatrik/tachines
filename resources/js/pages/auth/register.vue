<template>
    <div class="bg-white mb-20 flex flex-col">
        <h1 class="form-title">
            {{$t('create_user_on_tachines')}}
        </h1>
        <div class="flex flex-row mx-auto">
            <div class=" bg-blue-700 block w-14 text-center rounded-full">
                <label class=" text-4xl text-white  mt-2 font-headline">
                    1
                </label>
            </div>
            <div class="ml-8 bg-blue-400 block w-14 text-center rounded-full">
                <label class=" text-4xl text-white mt-2 font-headline">
                    2
                </label>
            </div>
        </div>
        <div class="form-container">
            <form>
                <Input
                        :label="$t('email')"
                        type="email"
                        placeholder="Any"
                        v-model="registerUser.email"
                        :error="form.errors().has('email')"
                        :message="form.errors().get('email')"
                        wrapper-class="mb-3"
                        id="field-email"
                />

                <Input
                        :label="$t('password')"
                        type="password"
                        placeholder="Any"
                        v-model="registerUser.password"
                        :error="form.errors().has('password')"
                        :message="form.errors().get('password')"
                        wrapper-class="mb-3"
                        id="field-password"
                />

                <Input
                        :label="$t('confirm_password')"
                        type="password"
                        placeholder="Any"
                        v-model="registerUser.password_confirmation"
                        wrapper-class="mb-3"
                        :error="form.errors().has('password_confirmation')"
                        :message="form.errors().get('password_confirmation')"
                />

                <div class="grid grid-cols-8 gap-4">
                    <div class="col-span-3">
                        <phone-code-drop-down id="ddlPhoneCode"
                                              v-model="form.phone_code"
                                              @onSelect="getPhoneCode"
                                              :error="form.errors().has('phone_code')"
                                              :message="form.errors().get('phone_code')"
                        />
                    </div>

                    <div class="col-span-5">
                        <Input
                                id="field-phone"
                                placeholder="12 34 56 78"
                                v-model="registerUser.phone"
                                wrapper-class="mb-3"
                                :error="form.errors().has('phone')"
                                :message="form.errors().get('phone')"
                        />
                    </div>
                </div>

                <label class="text-xs"
                >{{$t('already_user')}}
                    <a class="text-blue-400" href="/login">Login</a></label
                >

                <div class="w-full flex justify-center my-5">
                    <button-blue :handleClick="nextForm" extra-css="border-0 rounded-none"
                    >Continue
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
    import {mapGetters} from "vuex";
    import PhoneCodeDropDown from "../../components/Fields/PhoneCodeDropDown";

    export default {
        name: "register",
        middleware: "guest",
        layout:"basic",
        components: {
            PhoneCodeDropDown,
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
                phone_code: "+45",
                phone: "",
                address: "",
                country_id: 1,
                type: 1,
                website: "",
                photo: "",
                device_name: ""
            })
                .rules({
                    email: "email|required",
                    password: "required|same:password_confirmation|min:6",
                    password_confirmation: "required",
                    phone: "required",
                    phone_code: "required"
                })
                .messages({
                    "email.email": "Email field must be an email",
                    "email.required": "Required",
                    "password.required": "Password is required!",
                    "password.same": "Password did not match!",
                    "password.min": "Must at least 6 characters",
                    "password_confirmation.required": "Confirm Password is Required",
                    "phone.required": "Phone is required!",
                    "phone_code.required": "Code is required!"
                }),
            type: {
                selected: "Buyer",
                options: []
            }
        }),
        async mounted() {
            await this.usertypes();
            this.form.lastName = this.registerUser.lastName;
            this.form.firstName = this.registerUser.firstName;
            this.form.email = this.registerUser.email;
            this.form.companyName = this.registerUser.companyName;
            this.form.address = this.registerUser.address;
            this.form.password = this.registerUser.password;
            this.form.password_confirmation = this.registerUser.password_confirmation;
            this.form.phone_code = this.registerUser.phone_code;
            this.form.phone = this.registerUser.phone;
            this.form.country_id = this.registerUser.country_id;
            this.form.website = this.registerUser.website;
            this.form.photo = this.registerUser.photo;
            this.form.device_name = this.registerUser.device_name;
            this.form.type = this.registerUser.type;
            this.type.selected = this.type.options.find(
                item => item.id === this.registerUser.type
            ).value;
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async usertypes() {
                await axios
                    .get("/api/usertypes")
                    .then(response => {
                        this.type.options = response.data.result;
                    })
                    .catch(reason => {
                        this.error = reason;
                    });
            },
            getPhoneCode(e){
                this.form.phone_code = e;
            },
            updateUserType(e) {
                this.form.type = this.type.options.find(x => x.value === e).id;
            },
            async nextForm() {
                this.form.lastName = this.registerUser.lastName;
                this.form.firstName = this.registerUser.firstName;
                this.form.email = this.registerUser.email;
                this.form.companyName = this.registerUser.companyName;
                this.form.address = this.registerUser.address;
                this.form.password = this.registerUser.password;
                this.form.password_confirmation = this.registerUser.password_confirmation;
                this.form.phone_code = this.registerUser.phone_code;
                this.form.phone = this.registerUser.phone;
                this.form.country_id = this.registerUser.country_id;
                this.form.website = this.registerUser.website;
                this.form.photo = this.registerUser.photo;
                this.form.device_name = this.registerUser.device_name;
                this.form.type = this.registerUser.type;
                this.type.selected = this.type.options.find(
                    item => item.id === this.registerUser.type
                ).value;

                if (
                    !this.form
                        .validate()
                        .errors()
                        .any()
                ) {
                    await this.$store.dispatch("auth/updateRegisterUser", this.form.all());
                    this.$router.push({name: "registerInfo"});
                } else {
                    window.scrollTo(0, 0);
                }
            }
        },
        computed: {
            ...mapGetters({
                registerUser: "auth/registerUser"
            }),
        }
    };
</script>
