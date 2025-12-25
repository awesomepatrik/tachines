<template>
    <div class="flex flex-col min-h-screen justify-center items-center bg-gray-100">
        <navbar-login/>
        <div class="bg-white mb-20 flex flex-col w-full lg:w-3/12 mx-auto p-5">

            <h1 class="form-title">
                Admin Login
            </h1>

            <div class="mx-auto w-full px-10 ">
                <form>
                    <Input
                            :label="$t('email')"
                            type="email"
                            wrapper-class="mb-5"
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

                    <div class="w-full flex justify-end my-5">
                        <button-blue :handleClick="login">{{$t('login')}}</button-blue>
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
    import Navbar from "../../components/Navbar";
    import NavbarLogin from "./components/NavbarLogin";

    export default {
        middleware: "guest",
        layout: "admin",
        components: {
            NavbarLogin,
            Navbar,
            Logo,
            Input,
            Container,
            ButtonBlue,
        },
        data: () => ({
            email: "",
            password: "",
            device_name: "",
            remember: false,

            form: form({
                email: "",
                password: "",
                device_name: "",
            })
                .rules({
                    email: "email|required",
                    password: "required",
                })
                .messages({
                    "email.email": "Email field must be an email",
                    "email.required": "Required",
                    "password.required": "Password is required!",
                }),
        }),
        mounted() {
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async login() {
                this.form.email = this.email;
                this.form.password = this.password;
                this.form.device_name = this.device_name;

                if (!this.form.validate().errors().any()) {
                    // Submit the form.
                    this.form.device_name = this.form.email;
                    await this.$store.dispatch("global/setLoading", true);
                    let that = this;
                    await axios.get("/sanctum/csrf-cookie").then(async (response) => {
                        // Login...
                        let res = await axios.post("/api/adminLogin", that.form.all());
                        const data = res.data;

                        if (data.success) {
                            // Save the token.
                            that.$store.dispatch("auth/saveToken", {
                                token: data.token,
                                remember: that.remember,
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
                                position: "top-right",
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
                    this.$router.push({name: "admin.dashboard"});
                }
                this.$store.dispatch("global/setLoading", false);
            },
        },
        computed: {
            currentUser() {
                return this.$store.state.auth.user;
            },
        },
    };
</script>