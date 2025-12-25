<template>
  <div>
    <div class="">
      <div class="bg-white p-3 md:w-[30rem]">
        <h1 class="font-headline text-xl font-bold">{{$t('your_password')}}</h1>
        <hr class="my-2"/>
        <form @submit.prevent="update" @keydown="form.onKeydown($event)">
          <alert-success :form="form" :message="$t('password_updated')" />

          <div class="pass-container">
            <label class="">{{ $t('new_password') }}</label>
            <div class="">
              <input v-model="form.password" :class="{ 'is-invalid': form.errors.has('password') }" class="pass-input" type="password" name="password">
              <has-error :form="form" field="password" />
            </div>
          </div>

          <div class="pass-container">
            <label class="">{{ $t('confirm_password') }}</label>
            <div class="">
              <input v-model="form.password_confirmation" :class="{ 'is-invalid': form.errors.has('password_confirmation') }" class="pass-input" type="password" name="password_confirmation">
              <has-error :form="form" field="password_confirmation" />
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
  <!-- <card :title="$t('your_password')">
    <form @submit.prevent="update" @keydown="form.onKeydown($event)">
      <alert-success :form="form" :message="$t('password_updated')" />

      <div class="form-group row">
        <label class="col-md-3 col-form-label text-md-right">{{ $t('new_password') }}</label>
        <div class="col-md-7">
          <input v-model="form.password" :class="{ 'is-invalid': form.errors.has('password') }" class="form-control" type="password" name="password">
          <has-error :form="form" field="password" />
        </div>
      </div>

      <div class="form-group row">
        <label class="col-md-3 col-form-label text-md-right">{{ $t('confirm_password') }}</label>
        <div class="col-md-7">
          <input v-model="form.password_confirmation" :class="{ 'is-invalid': form.errors.has('password_confirmation') }" class="form-control" type="password" name="password_confirmation">
          <has-error :form="form" field="password_confirmation" />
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
  </card> -->
</template>

<script>
import Form from 'vform'
import ButtonBlue from '../../components/Button/ButtonBlue.vue';

export default {
  components: { ButtonBlue },
  scrollToTop: false,

  metaInfo () {
    return { title: this.$t('settings') }
  },
    mounted(){
        this.$store.dispatch("global/setLoading", false);
    },

  data: () => ({
    form: new Form({
      password: '',
      password_confirmation: ''
    })
  }),

  methods: {
    async update () {
      await this.form.patch('/api/settings/password')

      this.form.reset()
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
