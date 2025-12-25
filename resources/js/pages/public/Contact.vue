<template>
    <div class="flex flex-col justify-center items-center bg-white p-10 mb-10">
        <h1 class="form-title">
            {{$t('contact_us')}}
        </h1>

        <div class="flex flex-col mb-10 justify-center">
            <div class="contact-info mb-1.5">
                <span class="text-xs font-bold ">{{$t('phone')}} (DK):</span>
                <a class="text-xs font-normal" href="tel:+45 70250350">+45 70250350</a>
            </div>
            <div class="contact-info mb-1.5">
                <span class="text-xs font-bold ">Address:</span>
                <span class="text-xs font-normal"> Adelgade 85a 1., 8660 Skanderborg, Denmark</span>
            </div>
        </div>

        <div class="flex w-full lg:w-1/2 border border-gray-200 ">
            <tabs :default-index="tabIndex">
                <tab-menu-contact>
                    <tab-item :is-initial-load="initialLoad">
                        <template v-slot:default="activeTrail">
                            <div class="flex items-center justify-center w-full">
                                <span class="font-semibold text-lg"
                                      :class="[{ 'text-black': activeTrail.active }, { 'text-gray-600 ' : !activeTrail.active }]">{{$t('sales')}}</span>
                            </div>
                        </template>
                    </tab-item>

                    <tab-item :is-initial-load="initialLoad">
                        <template v-slot:default="activeTrail">
                            <div class="flex items-center justify-center w-full">
                                <span class="text-gray-600 font-semibold text-lg"
                                      :class="[{ 'text-black': activeTrail.active }, { 'text-gray-600 ' : !activeTrail.active }]">{{$t('technical_support')}}</span>
                            </div>
                        </template>
                    </tab-item>
                </tab-menu-contact>


                <tab-content>
                    <form class="flex flex-col w-full px-10 py-10">

                        <Input
                                :label="$t('your_name')"
                                type="text"
                                :placeholder="$t('your_name_placeholder')"
                                v-model="form_sales.name"
                                wrapper-class="mb-3"
                                id="field-name"
                                :error="form_sales.errors().has('name')"
                                :message="form_sales.errors().get('name')"
                        />

                        <Input
                                :label="$t('your_email')"
                                type="email"
                                :placeholder="$t('your_email_placeholder')"
                                v-model="form_sales.email"
                                wrapper-class="mb-3"
                                id="field-email"
                                :error="form_sales.errors().has('email')"
                                :message="form_sales.errors().get('email')"
                        />


                        <TextArea
                                :label="$t('message')"
                                :placeholder="$t('message_placeholder')"
                                v-model="form_sales.message"
                                wrapper-class="mb-3"
                                id="field-message"
                                :error="form_sales.errors().has('message')"
                                :message="form_sales.errors().get('message')"
                        />

                        <div class="mb-6 flex w-full justify-center">
                            <button-blue
                                    extra-css="border-0 rounded-none p-10"
                                    :handle-click="submitContactSales"
                            >
                                {{$t('submit_contact_and_feedback')}}
                            </button-blue>
                        </div>
                    </form>
                </tab-content>

                <tab-content>
                    <form class="flex flex-col w-full px-10 py-10">

                        <Input
                                :label="$t('your_name')"
                                type="text"
                                :placeholder="$t('your_name_placeholder')"
                                v-model="form_technical.name"
                                wrapper-class="mb-3"
                                id="field-name"
                                :error="form_technical.errors().has('name')"
                                :message="form_technical.errors().get('name')"
                        />

                        <Input
                                :label="$t('your_email')"
                                type="email"
                                :placeholder="$t('your_email_placeholder')"
                                v-model="form_technical.email"
                                wrapper-class="mb-3"
                                id="field-email"
                                :error="form_technical.errors().has('email')"
                                :message="form_technical.errors().get('email')"
                        />


                        <TextArea
                                :label="$t('message')"
                                type="email"
                                :placeholder="$t('message_placeholder')"
                                v-model="form_technical.message"
                                wrapper-class="mb-3"
                                id="field-message"
                                :error="form_technical.errors().has('message')"
                                :message="form_technical.errors().get('message')"
                        />

                        <div class="mb-6 flex w-full justify-center">
                            <button-blue
                                    extra-css="border-0 rounded-none p-10"
                                    :handle-click="submitContactTechnical"
                            >
                                {{$t('submit_contact_and_feedback')}}
                            </button-blue>
                        </div>
                    </form>
                </tab-content>
            </tabs>

        </div>


    </div>
</template>

<script>
    import Input from "../../components/Fields/Input";
    import TextArea from "../../components/Fields/TextArea";
    import form from "vuejs-form";
    import ButtonBlue from "../../components/Button/ButtonBlue";
    import Tabs from "../../components/Tabs/Tabs";
    import TabItem from "../../components/Tabs/TabItem";
    import TabContent from "../../components/Tabs/TabContent";
    import TabMenuContact from "../../components/Tabs/TabMenuContact.vue";

    export default {
        name: "Contact",
        components: {TabContent, TabItem, Tabs, ButtonBlue, TextArea, Input,TabMenuContact},
        async mounted(){
            await this.$store.dispatch('global/setLoading', false);
        },
        data(){
            return {
                tabIndex:0,
                initialLoad:false,
                form_sales:form({
                    name:'',
                    email:'',
                    email_to:'sales@tachines.com',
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
                }),
                form_technical:form({
                    name:'',
                    email:'',
                    email_to:'rasmus@tachines.com',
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
            async submitContactSales(){
                if (!this.form_sales.validate().errors().any()){
                    await this.$store.dispatch('global/setLoading', true);
                    await axios.post('/api/submitContact',this.form_sales.all()).then(response =>{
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

            },
            async submitContactTechnical(){
                if (!this.form_technical.validate().errors().any()){
                    await this.$store.dispatch('global/setLoading', true);
                    await axios.post('/api/submitContact',this.form_technical.all()).then(response =>{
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