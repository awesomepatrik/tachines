<template>
    <div class="flex flex-col">

        <h2 class="text-2xl p-3 font-bold text-black mb-3 flex w-full justify-end">{{ name}}</h2>
        <panel title="XML Feed Details" content-class="grid grid-cols-6">
            <div class="col-span-6 px-3 items-center mb-3">
                <Input type="text"
                       v-model="form.source"
                       id="txtSource"
                       label="XML Source"
                       :error="form.errors().has('source')"
                       :message="form.errors().get('source')"
                />
            </div>

            <div class="col-span-3 px-3 items-center mb-3">
                <Select @input="frequencySelected"  :options="cron.options" v-model="cron.selected" label="Frequency"/>
            </div>

            <div class="col-span-3 px-3 items-center mb-3">
                <Select @input="statusSelected"  :options="status.options" v-model="status.selected"  label="Status"/>
            </div>
        </panel>

        <div class="flex relative w-full justify-end items-center">
            <button-red :handle-click="back" extra-css="mt-3 mr-3">Cancel</button-red>
            <button-blue :handle-click="save" extra-css="mt-3">Save</button-blue>
        </div>


    </div>

</template>

<script>
    import TableList from "../../../components/Table/TableList";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import Input from "../components/Input";
    import Select from "../components/Select";
    import Pagination from "../../../components/Pagination";
    import form from 'vuejs-form'
    import ButtonRed from "../../../components/Button/ButtonRed";
    import Panel from "../../../components/Panel";

    export default {
        name: "apiEngineSetup",
        components: {Panel, ButtonRed, Select, Pagination, Input, ButtonBlue, TableList},
        data() {
            return {

                name: '',
                links: [],
                form: form({
                    id: this.$route.params.xmlId,
                    userId: this.$route.params.userId,
                    source: '',
                    cronId:1,
                    status:1
                }).rules({
                    source:'required',
                }).messages({
                    'source.required' : 'Source is required!'
                }),
                cron:{
                    selected:'Daily',
                    options:[]
                },
                status:{
                    selected: 'Active',
                    options:[
                        {id: 1, value: 'Active'},
                        {id: 0, value: 'Inactive'}
                    ]
                }
            }
        },
        async mounted() {
            // await this.$store.dispatch('global/setLoading', true);
            await this.getFrequencies();
            await this.getDealer();
            if(this.form.id){
                await this.getXmlFeedDetails();
            }
            await this.$store.dispatch('global/setLoading', false);
        },
        methods: {
            async getXmlFeedDetails(){
                await axios.post('/api/admin/xmlFeedDetails',{id: this.form.id}).then(response =>{
                    if(response.data.success){
                        const cronId = response.data.result.cron_id;
                        const status = response.data.result.status;
                        this.form.source = response.data.result.sync_url;
                        this.form.cronId = cronId;
                        this.form.status = status;
                        this.cron.selected = this.cron.options.find(x => x.id === cronId).value;
                        this.status.selected = this.status.options.find(x => x.id === status).value;
                    }
                })
            },
            async getDealer(){
                await axios.post('/api/users',{id:this.form.userId}).then(response => {
                    if(response.data.success){
                        this.name = response.data.result.name
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e =>{
                    console.log(e);
                })
            },
            async getFrequencies(){
                await axios.get('/api/cronFrequencies').then(response =>{
                    if(response.data.success){
                        this.cron.options = response.data.result;
                    }
                }).catch(e =>{
                    console.log(e);
                })
            },
            frequencySelected(e){
                this.cron.selected = e;
                this.form.cronId = this.cron.options.find(item => item.value === e).id;
            },
            statusSelected(e){
                this.status.selected = e;
                this.form.status = this.status.options.find(x => x.value === e).id;
            },
            async save(){
                if(!this.form.validate().errors().any()){
                    this.$store.dispatch('global/setLoading',true);

                    await axios.post('/api/admin/saveXMLFeed', this.form.all()).then(response =>{
                        if(response.data.success){
                            this.$toast.open({
                                message:
                                    `<h2>Message</h2> <p>${response.data.message}</p> `,
                                type: "success",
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
                    this.$store.dispatch('global/setLoading',false);
                }else{
                    window.scrollTo(0,0);
                }
            },
            back() {
                this.$router.push({name: 'admin.xmlFeedDetails', params:{userId:this.form.userId}})
            }
        }
    }
</script>

<style scoped>

</style>