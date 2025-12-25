<template>
    <div class="flex flex-col bg-white p-10 mb-10 justify-center items-center">
        <h1 class="form-title">
            {{$t('service_3')}}
        </h1>

        <form class="w-full lg:w-1/2">

            <div class="flex flex-col mb-10">
                <div class="contact-info mb-1.5">
                    <span class="text-xs font-bold ">{{$t('phone')}} (DK):</span>
                    <a class="text-xs font-normal" href="tel:+45 70250350">+45 70250350</a>
                </div>
                <!--<div class="contact-info mb-1.5">-->
                    <!--<span class="text-xs font-bold ">{{$t('sales_email')}}:</span>-->
                    <!--<a class="text-xs font-normal " href="mailto:martin@tachines.com">martin@tachines.com</a>-->
                <!--</div>-->
                <!--<div class="contact-info mb-1.5">-->
                    <!--<span class="text-xs font-bold ">{{$t('technical_support_email')}}:</span>-->
                    <!--<a class="text-xs font-normal " href="mailto:rasmus@tachines.com">rasmus@tachines.com</a>-->
                <!--</div>-->
                <div class="contact-info mb-1.5">
                    <span class="text-xs font-bold ">Address:</span>
                    <span class="text-xs font-normal"> Adelgade 85a 1., 8660 Skanderborg, Denmark</span>
                </div>
            </div>

            <Input
                    :label="$t('your_name')"
                    type="text"
                    :placeholder="$t('your_name_placeholder')"
                    v-model="form.name"
                    wrapper-class="mb-3"
                    id="field-name"
                    :error="form.errors().has('name')"
                    :message="form.errors().get('name')"
            />

            <Input
                    :label="$t('your_email')"
                    type="email"
                    :placeholder="$t('your_email_placeholder')"
                    v-model="form.email"
                    wrapper-class="mb-3"
                    id="field-email"
                    :error="form.errors().has('email')"
                    :message="form.errors().get('email')"
            />


            <TextArea
                    :label="$t('message')"
                    :placeholder="$t('message_placeholder')"
                    v-model="form.message"
                    wrapper-class="mb-3"
                    id="field-message"
                    :error="form.errors().has('message')"
                    :message="form.errors().get('message')"
            />

            <div class="mb-6 flex w-full justify-center">
                <button-blue
                        extra-css="border-0 rounded-none p-10"
                        :handle-click="submitContact"
                >
                    {{$t('submit_contact_and_feedback')}}
                </button-blue>
            </div>
        </form>

    </div>
</template>

<script>
    import Input from "../../components/Fields/Input";
    import TextArea from "../../components/Fields/TextArea";
    import form from "vuejs-form";
    import ButtonBlue from "../../components/Button/ButtonBlue";

    export default {
        name: "FeedBack",
        components: {ButtonBlue, TextArea, Input},
        async mounted(){
            await this.$store.dispatch('global/setLoading', false);
        },
        data(){
            return {
                form:form({
                    name:'',
                    email:'',
                    message:''
                }).rules({
                    name:'required',
                    email:'email|required',
                    message:'required'
                }).messages({
                    'name.required': 'Name is required!',
                    'email.required': 'Email is required!',
                    'email.email': 'Email field must be an email',
                    'message.required': 'Message is required!'
                })
            }
        },
        methods:{
            async submitContact(){


                if (!this.form.validate().errors().any()){
                    await this.$store.dispatch('global/setLoading', true);
                    await axios.post('/api/submitContact',this.form.all()).then(response =>{
                        if(response.data.success){
                            this.$toast.open({
                                message:
                                    `<h2>Success!</h2> ${response.data.message}`,
                                type: "success",
                                position: "top-right",
                            });
                        }else{
                            this.$toast.open({
                                message:
                                    `<h2>Error !</h2> ${response.data.message}`,
                                type: "error",
                                position: "top-right",
                            });
                        }
                    })
                    await this.$store.dispatch('global/setLoading', false);
                }else{
                    window.scrollTo(0, 0);
                }


            }
        }
    }
</script>

<style scoped>

</style>