<template>
    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
        <panel title="Brand Information" wrapper-class="col-span-1 lg:col-span-12">
            <form>
                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-1">
                            <span class="text-sm font-bold text-gray-600  tracking-wide"> ID </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Input type="text" id="txtId"
                                   v-model="form.id"
                                   :disabled="true"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-1">
                            <span class="text-sm font-bold text-gray-600  tracking-wide"> Brand </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Input type="text" id="txtBrand"
                                   v-model="form.name"
                                   :error="form.errors().has('name')"
                                   :message="form.errors().get('name')"
                            />
                        </div>
                    </div>
                </div>

                <div class="col-span-1 lg:col-span-12 mb-2 items-center xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                        <div class="col-span-1 lg:col-span-1">
                            <span class="text-sm font-bold text-gray-600  tracking-wide"> Status </span>
                        </div>
                        <div class="col-span-1 lg:col-span-5">
                            <Select id="ddlStatus" @input="statusChange" v-model="status.selected"
                                    :options="status.options" label=""/>
                        </div>
                    </div>
                </div>
            </form>
        </panel>
        <div class="col-span-1 lg:col-span-12 xxs:my-5 xs:my-5 sm:my-5 md:my-5 lg:my-5 xl:my-2">
            <div class="flex justify-end mt-3">
                <ButtonRed to="/admin/brands" extra-css="mr-3">Cancel</ButtonRed>
                <ButtonBlue :handle-click="save">Save</ButtonBlue>
            </div>
        </div>
    </div>
</template>

<script>
    import Input from "../components/Input";
    import Select from "../components/Select";
    import ImageUploader from "../../../components/Fields/ImageUploader";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import SingleImageUploader from "../../../components/Fields/SingleImageUploader";
    import {mapGetters} from 'vuex';
    import form from 'vuejs-form';
    import Panel from "../../../components/Panel";

    export default {
        name: "info",
        components: {Panel, SingleImageUploader, ButtonBlue, ButtonRed, ImageUploader, Select, Input},
        data() {
            return {
                form: form({
                    id: this.$route.params.id,
                    name: '',
                    status:true
                }).rules({
                    name: 'required',
                }).messages({
                    'name.required' : 'Brand is required!'
                }),
                status:{
                    selected:'Active',
                    options :[
                        {id:true, value:'Active'},
                        {id:false, value:'Inactive'}
                    ]
                },
            }
        },
        async mounted() {
            // await this.$store.dispatch('global/setLoading', true);
            if(this.$route.params.id){
                await this.getBrandInfo();
            }
            await this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            statusChange(e) {
                this.status.selected = e;
                this.form.status = this.status.options.find(x => x.value === e).id;
            },
            async getBrandInfo() {
                await axios.post('/api/admin/brands', {id: this.form.id}).then(response => {
                    if (response.data.success) {
                        this.form.id = response.data.result.id;
                        this.form.name = response.data.result.name;
                        this.status.selected = this.status.options.find(x => x.id === response.data.result.active).value;
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e => {
                    console.log(e)
                })
            },
            async save(){
                await this.$store.dispatch('global/setLoading',true);
                await axios.post('/api/admin/brand/save', this.form.all()).then(async response =>{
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
            }

        }

    }
</script>

<style scoped>

</style>