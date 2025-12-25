<template>
  <div>
    <div class="">
      <div class="bg-white p-3 md:w-[30rem]">
        <h1 class="font-headline text-xl font-bold">{{$t('your_info')}}</h1>
        <hr class="my-2"/>
        <form @submit.prevent="update" @keydown="form.onKeydown($event)">
            <alert-success :form="form" :message="$t('info_updated')"/>

            <div class="pass-container">
                <label class="">{{ $t('name') }}</label>
                <div class="select-cls">
                    <input v-model="form.name" :class="{ 'is-invalid': form.errors.has('name') }" class="pass-input"
                           type="text" name="name">
                    <has-error :form="form" field="name"/>
                </div>
            </div>

            <div class="pass-container">
                <label class="">{{ $t('email') }}</label>
                <div class="select-cls">
                    <input v-model="form.email" :class="{ 'is-invalid': form.errors.has('email') }" class="pass-input"
                           type="email" name="email">
                    <has-error :form="form" field="email"/>
                </div>
            </div>

            <div class="pass-container">
                <div class="">
                    <button-blue :handle-click="() => update()">
                      {{ $t('update') }}
                    </button-blue>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
    <!-- <card-wrapper :title="$t('your_info')">
        <form @submit.prevent="update" @keydown="form.onKeydown($event)">
            <alert-success :form="form" :message="$t('info_updated')"/>

            <div class="form-group row">
                <label class="col-md-3 col-form-label text-md-right">{{ $t('name') }}</label>
                <div class="col-md-7">
                    <input v-model="form.name" :class="{ 'is-invalid': form.errors.has('name') }" class="form-control"
                           type="text" name="name">
                    <has-error :form="form" field="name"/>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label text-md-right">{{ $t('email') }}</label>
                <div class="col-md-7">
                    <input v-model="form.email" :class="{ 'is-invalid': form.errors.has('email') }" class="form-control"
                           type="email" name="email">
                    <has-error :form="form" field="email"/>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-9 ml-md-auto">
                    <v-button :loading="form.busy" type="success">
                        {{ $t('update') }}
                    </v-button>
                </div>
            </div>
        </form>
    </card-wrapper> -->
</template>

<script>
    import Form from 'vform'
    import {mapGetters} from 'vuex'
    import ButtonBlue from '../../components/Button/ButtonBlue.vue'

    export default {
        components: { ButtonBlue },
        scrollToTop: false,

        metaInfo() {
            return {title: this.$t('settings')}
        },

        data: () => ({
            form: new Form({
                name: '',
                email: ''
            })
        }),

        mounted(){
            this.$store.dispatch("global/setLoading", false);
        },

        computed: mapGetters({
            user: 'auth/user'
        }),

        created() {
            // Fill the form with user data.
            this.form.keys().forEach(key => {
                this.form[key] = this.user[key]
            })
        },

        methods: {
            async update() {
                const {data} = await this.form.post('/api/settings/profile')

                this.$store.dispatch('auth/updateUser', {user: data})
            }
        }
    }
</script>

<style lang="scss" scoped>
.pass-container {
    @apply my-3
}
input {
    @apply w-full
}
label {
    @apply font-bold
}
.pass-input {
    @apply transition-all duration-200 ease-in-out border outline-none focus:border-transparent focus:ring-blue-200 border-gray-200 p-2 focus:outline-none w-full
}
</style>
