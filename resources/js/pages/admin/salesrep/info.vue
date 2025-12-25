<template>
    <div class="flex flex-col items-center justify-between">
        <panel title="Sales Representative Details" wrapper-class="w-full">
            <form>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-1">
                        <Select
                                label="Dealer"
                                id="ddlDealer"
                                v-model="dealer.selected"
                                :options="dealer.options"
                                :disabled="true"
                                @input="dealerChange"
                        />
                    </div>

                    <div class="col-span-1">
                        <Select
                                label="Is Standard"
                                id="ddlStandard"
                                v-model="is_standard.selected"
                                :options="is_standard.options"
                                @input="standardChange"
                        />
                    </div>

                    <div class="col-span-1">
                        <Input
                                label="Name"
                                id="txtName"
                                v-model="form.name"
                        />
                    </div>

                    <div class="col-span-1">
                        <Input
                                label="Email"
                                id="txtEmail"
                                v-model="form.email"
                        />
                    </div>

                    <div class="col-span-1">
                        <Input
                                label="Phone"
                                id="txtPhone"
                                v-model="form.phone"
                        />
                    </div>

                    <div class="col-span-1">
                        <Input
                                label="Mobile"
                                id="txtMobile"
                                v-model="form.mobile_no"
                        />
                    </div>

                    <div class="col-span-1">
                        <Input
                                label="CVR No."
                                id="txtCVR"
                                v-model="form.cvr_no"
                        />
                    </div>

                    <div class="col-span-1">
                        <Input
                                label="Corporation"
                                id="txtCorp"
                                v-model="form.corporation"
                        />
                    </div>
                </div>
            </form>
        </panel>

        <div class="flex w-full justify-end mt-3">
            <ButtonRed  :handle-click="cancel" extra-css="mr-3">Cancel</ButtonRed>
            <ButtonBlue :handle-click="save">Save</ButtonBlue>
        </div>
    </div>
</template>

<script>
    import Input from "../components/Input";
    import Select from "../components/Select";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import {mapGetters} from 'vuex';
    import form from 'vuejs-form';
    import Panel from "../../../components/Panel";

    export default {
        name: "info",
        components: {Panel, ButtonBlue, ButtonRed, Select, Input},
        data() {
            return {
                form: form({
                    id: this.$route.params.id,
                    dealer_id:'',
                    name: '',
                    email:'',
                    phone: '',
                    mobile_no:'',
                    cvr_no: '',
                    corporation: '',
                    is_standard:false
                }).rules({
                    name: 'required',
                }).messages({
                    'name.required' : 'name is required!'
                }),
                is_standard: {
                    selected: "No",
                    options: [
                        { id: 1, value: "Yes" },
                        { id: 0, value: "No" },
                    ],
                },
                dealer:{
                    selected:"",
                    options:[]
                }
            }
        },
        async mounted() {
            // await this.$store.dispatch('global/setLoading', true);
            await this.getDealers();
            if(this.$route.params.id){
                await this.getSalesRepInfo();
            }
            await this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            dealerChange(e){
                this.dealer.selected = e;
                this.form.dealer_id = this.dealer.options.find(x => x.value === e).id;
            },
            standardChange(e) {
                this.status.selected = e;
                this.form.is_standard = this.is_standard.options.find(x => x.value === e).id;
            },
            async getDealers() {
                await axios.post('/api/dealerList')
                    .then((response) => {
                        this.dealer.options = response.data.result;
                    })
                    .catch((reason) => {
                        this.error = reason;
                    });
            },
            async getSalesRepInfo() {
                await axios.post('/api/admin/salesrep', {id: this.form.id}).then(response => {
                    if (response.data.success) {
                        this.form.id = response.data.result.id;
                        this.form.dealer_id = response.data.result.dealer_id;
                        this.form.name = response.data.result.name;
                        this.form.email = response.data.result.email;
                        this.form.phone = response.data.result.phone;
                        this.form.mobile_no = response.data.result.mobile_no;
                        this.form.cvr_no = response.data.result.cvr_no;
                        this.form.corporation = response.data.result.corporation;
                        this.is_standard.selected = this.is_standard.options.find(x => x.id === response.data.result.is_standard).value;
                        this.dealer.selected = this.dealer.options.find(x => x.id === response.data.result.dealer_id).value;
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e => {
                    console.log(e)
                })
            },
            async save(){
                await this.$store.dispatch('global/setLoading',true);
                await axios.post('/api/salesrep/save', this.form.all()).then(async response =>{
                    if(response.data.success){
                        this.form.id = response.data.result.id;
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
                await this.$store.dispatch('global/setLoading',false);
            },
            cancel(){
                this.$router.go(-1);
            }

        }

    }
</script>

<style scoped>

</style>