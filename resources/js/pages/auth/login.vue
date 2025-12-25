<template>
    <div>
        <div class="bg-white border border-gray-100 p-5 d-md-table">

            <h1 class="form-title">
                {{$t('login')}}
            </h1>

            <div class="form-container">
                <form>
                    <Input
                            :label="$t('email')"
                            type="email"
                            wrapper-class="mb-3"
                            id="field-email"
                            v-model="email"
                            :error="form.errors().has('email')"
                            :message="form.errors().get('email')"
                    />

                    <Input
                            :label="$t('password')"
                            type="password"
                            wrapper-class="mb-3"
                            id="field-password"
                            v-model="password"
                            :error="form.errors().has('password')"
                            :message="form.errors().get('password')"
                    />

                    <checkbox v-model="remember" name="remember" class="mb-5">
                        {{$t('remember_me')}}
                    </checkbox>
                    <router-link class=" d-flex text-blue-400 text-sm -mt-10 mb-10" to="/password/reset">
                        {{$t('forgot_password')}}?
                    </router-link>

                    <p class="text-sm">
                        {{$t('dont_have_account')}}
                        <router-link to="/register" class="text-blue-400"
                        >
                            {{$t('register')}}
                        </router-link
                        >
                    </p>

                    <div class="w-full flex justify-center my-5">
                        <button-blue :handleClick="login" class="border-0 rounded-none"
                        >{{$t('login')}}
                        </button-blue
                        >
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
    import Input from "../../components/Fields/Input.vue";
    import ButtonBlue from "../../components/Button/ButtonBlue.vue";
    import Container from "../../components/Container.vue";
    import form from "vuejs-form";
    import Cookies from "js-cookie";
    import Logo from "../../components/Logo";
    import NavbarLogin from "../admin/components/NavbarLogin";
    import FooterLayout from "../../components/Footer/FooterLayout";

    export default {
        middleware: "guest",
        layout:'basic',
        components: {
            FooterLayout,
            NavbarLogin,
            Logo,
            Input,
            Container,
            ButtonBlue
        },
        data: () => ({
            email: "",
            password: "",
            device_name: "",
            remember: false,

            form: form({
                email: "",
                password: "",
                device_name: ""
            })
                .rules({
                    email: "email|required",
                    password: "required"
                })
                .messages({
                    "email.email": "Email field must be an email",
                    "email.required": "Required",
                    "password.required": "Password is required!"
                })
        }),
        mounted() {
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async login() {
                this.form.email = this.email;
                this.form.password = this.password;
                this.form.device_name = this.device_name;

                if (
                    !this.form
                        .validate()
                        .errors()
                        .any()
                ) {
                    // Submit the form.
                    this.form.device_name = this.form.email;
                    await this.$store.dispatch("global/setLoading", true);
                    let that = this;
                    await axios.get("/sanctum/csrf-cookie").then(async response => {
                        // Login...
                        let res = await axios.post("/api/login", that.form.all());
                        const data = res.data;

                        if (data.success) {
                            // Save the token.
                            that.$store.dispatch("auth/saveToken", {
                                token: data.token,
                                remember: that.remember
                            });

                            // Fetch the user.
                            await that.$store.dispatch("auth/fetchUser", data.token);

                            // Redirect home.
                            that.redirect();
                        } else {
                            await this.$store.dispatch("global/setLoading", false);
                            this.$toast.open({
                                message: `<h2>Message</h2> <p>Invalid Credentials</p> `,
                                type: "error",
                                position: "top-right"
                            });
                        }
                    });
                } else {
                    window.scrollTo(0, 0);
                }
            },
            redirect() {
                const intendedUrl = Cookies.get("intended_url");
                if (intendedUrl) {
                    Cookies.remove("intended_url");
                    this.$router.push({path: intendedUrl});
                } else {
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
                    } else if (
                        this.currentUser.user_type.id === 3 ||
                        this.currentUser.user_type.type === "Dealer"
                    ) {
                        this.$router.push({name: "admin.dashboard"});
                    }
                    }
                    this.$store.dispatch("global/setLoading", false);
                }
            },
            computed: {
                currentUser() {
                    return this.$store.state.auth.user;
                }
            }
        };
</script>
