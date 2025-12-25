<template>
    <div class="grid grid-cols-1">
        <div class="col-span-1 flex w-full justify-end">
            <user-filter
                    @filters="getFilters"
                    wrapper-class="w-full lg:w-1/2"
            />
        </div>
        <table-list :enable-select="false"
                    :columns="columns"
                    :data="data" :actions="actions"
                    :pagination-links="links"
                    :pagination-data="paginationData"
                    @paginationClick="getLink"
                    label="Dealers"
        >

        </table-list>
    </div>

</template>

<script>
    import TableList from "../../../components/Table/TableList";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import Pagination from "../../../components/Pagination";
    import Input from "../../../components/Fields/Input";
    import UserFilter from "../components/Filters/UserFilter";
    export default {
        name: "apiEngineSetup",
        components: {UserFilter, Input, Pagination, ButtonRed, ButtonBlue, TableList},
        data(){
            return {
                name:'',
                columns:[
                    {name : 'id', text : '#'},
                    {
                        text:'Name',
                        render: (row, index) => {
                            return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full"
                                            src="${row.photo_url}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-gray-900">${row.name}</div>
                                        <div class="text-sm leading-5 text-gray-500">${row.email}</div>
                                    </div>
                                </div>`
                        }
                    },
                    {name : 'xml.total_xml', text: 'Total XML Feeds'},
                    {name : 'xml.total_ads', text: 'Total Ads'}
                ],
                data:[],
                actions:[
                    {
                        text: '<i class="far fa-check-square"></i>',
                        class: '',
                        action : (row, index) => {
                            //take action
                            this.select(row);
                        }
                    }
                ],
                links:[],
                form:{
                    count:20,
                    type:2,
                },
                paginationData:null
            }
        },
        async mounted(){
            await this.getXmlFeeds();
            await this.$store.dispatch('global/setLoading', false);
        },
        methods :{
            async getXmlFeeds(url = ''){
                // this.$store.dispatch('global/setLoading',true);
                await axios.post(url === '' ? '/api/admin/users' : url, this.form).then(response =>{
                    if(response.data.success){
                        this.data = response.data.result.data;
                        this.links = response.data.result.links
                        delete response.data.result.data;
                        this.paginationData = response.data.result;
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e =>{
                    console.log(e)
                });

                this.$store.dispatch('global/setLoading',false)
            },
            getLink(e){
                this.getXmlFeeds(e);
            },
            getFilters(e){
                this.form = e;
                this.form.name = this.name;
                this.getXmlFeeds();
            },
            search(){
                this.getXmlFeeds();
            },
            async select(row){
                this.$router.push({name:'admin.xmlFeedDetails', params:{userId:row.id}})
            }
        }
    }
</script>

<style scoped>

</style>