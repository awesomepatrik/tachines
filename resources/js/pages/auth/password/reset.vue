<template>
    <div class="row">
        <div class="col-lg-8 m-auto">
            <card :title="$t('reset_password')">
                <form @submit.prevent="reset" @keydown="form.onKeydown($event)">
                    <alert-success :form="form" :message="status"/>

                    <!-- Email -->
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label text-md-right">{{ $t('email') }}</label>
                        <div class="col-md-7">
                            <input v-model="form.email" :class="{ 'is-invalid': form.errors.has('email') }"
                                   class="form-control" type="email" name="email" readonly>
                            <has-error :form="form" field="email"/>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label text-md-right">{{ $t('password') }}</label>
                        <div class="col-md-7">
                            <input v-model="form.password" :class="{ 'is-invalid': form.errors.has('password') }"
                                   class="form-control" type="password" name="password">
                            <has-error :form="form" field="password"/>
                        </div>
                    </div>

                    <!-- Password Confirmation -->
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label text-md-right">{{ $t('confirm_password') }}</label>
                        <div class="col-md-7">
                            <input v-model="form.password_confirmation"
                                   :class="{ 'is-invalid': form.errors.has('password_confirmation') }"
                                   class="form-control" type="password" name="password_confirmation">
                            <has-error :form="form" field="password_confirmation"/>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group row">
                        <div class="col-md-9 ml-md-auto">
                            <v-button :loading="form.busy">
                                {{ $t('reset_password') }}
                            </v-button>
                        </div>
                    </div>
                </form>
            </card>
        </div>
    </div>
</template>

<script>
    import Form from 'vform'
    import Cookies from "js-cookie";

    export default {
        middleware: 'guest',

        metaInfo() {
            return {title: this.$t('reset_password')}
        },

        data: () => ({
            status: '',
            form: new Form({
                token: '',
                email: '',
                password: '',
                password_confirmation: ''
            })
        }),

        async created() {
            this.form.email = this.$route.query.email;
            this.form.token = this.$route.params.token;
            await this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            async reset() {
                const {data} = await this.form.post('/api/password/reset').then(async value =>{
                    await this.login();
                });

                this.status = data.status

                this.form.reset()
            },
            async login() {

                // Submit the form.
                this.form.device_name = this.form.email;
                await this.$store.dispatch("global/setLoading", true);
                let that = this;
                await axios.get("/sanctum/csrf-cookie").then(async response => {
                    // Login...
                    let res = await axios.post("/api/login", that.form);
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

            },
            redirect() {
                const intendedUrl = Cookies.get("intended_url");
                if (intendedUrl) {
                    Cookies.remove("intended_url");
                    this.$router.push({ path: intendedUrl });
                } else {
                    if (
                        this.currentUser.user_type.id === 1 ||
                        this.currentUser.user_type.type === "Buyer"
                    ) {
                        this.$router.push({ name: "dashboard.index" });
                    } else if (
                        this.currentUser.user_type.id === 2 ||
                        this.currentUser.user_type.type === "Dealer"
                    ) {
                        this.$router.push({ name: "dashboard.index" });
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

    }
</script>
