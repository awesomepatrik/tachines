<template>
    <div class="grid grid-cols-1">
        <h2 class="text-2xl mb-5 font-bold text-black flex justify-end">{{ dealerName}}</h2>


        <div class="flex justify-start mb-3">
            <ButtonBlue :handle-click="newBanner" extra-css="mt-3">New Banner</ButtonBlue>
        </div>
        <table-list :enable-select="false"
                    :columns="columns"
                    :data="data"
                    :actions="actions"
                    :pagination-links="links"
                    :pagination-data="paginationData"
                    @paginationClick="getLink"
        >
        </table-list>


        <div class="flex justify-end mb-3">
            <ButtonRed to="/admin/banner-ads-list" extra-css="mt-3">Cancel</ButtonRed>
        </div>
    </div>

</template>

<script>
    import TableList from "../../../components/Table/TableList";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import Pagination from "../../../components/Pagination";
    import Input from "../../../components/Fields/Input";
    import Panel from "../../../components/Panel";
    export default {
        name: "bannerAdsDetails",
        components: {Panel, Input, Pagination, ButtonRed, ButtonBlue, TableList},
        data(){
            return {
                userId:this.$route.params.userId,
                dealerName:'',
                columns:[
                    {
                        text:'Banner',
                        render:(row,index) =>{
                            return `<div class="inline-flex w-20 h-20">
                                        <img class="w-20 h-20 object-contain" src="${row.banner_url}"/>
                                    </div>`
                        }
                    },
                    {name:'view_count', text:'View Count'},
                    {name:'limit', text: 'Limit'},
                    {
                        text:'Banner position',
                        render:(row,index) =>{
                            var adPosition = row.order == 0? 'Center':'Side'
                            return `<div>${adPosition}</div>`
                        }
                    },
                ],
                data:[],
                actions:[
                    {
                        text: 'Edit',
                        class: '',
                        action : (row, index) => {
                            //take action
                            this.edit(row);
                        }
                    }
                ],
                links:[],
                paginationData:null
            }
        },
        async mounted(){
            // await this.$store.dispatch('global/setLoading', true);
            await this.getDealer();
            await this.getBannerDetails();
            await this.$store.dispatch('global/setLoading', false);
        },
        methods :{
            async getDealer(){
                await axios.post('/api/users',{id:this.userId}).then(response => {
                    if(response.data.success){
                        this.dealerName = response.data.result.name
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e =>{
                    console.log(e);
                })
            },
            async getBannerDetails(url = ''){
                await axios.post(url === '' ? '/api/admin/bannerAds' : url,{userId:this.userId}).then(response =>{
                    if(response.data.success){
                        this.data = response.data.result.data;
                        this.links = response.data.result.links;
                        delete response.data.result.data;
                        this.paginationData = response.data.result;
                    }else{
                        this.$toast.open({
                            message:
                                `<h2>Error!</h2> <p>${response.data.message}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    }
                }).catch(e => {
                    this.$toast.open({
                        message:
                            `<h2>Error!</h2> <p>${e}</p>`,
                        type: "error",
                        position: "top-right",
                    });
                })
            },
            getLink(e){
                this.getBannerDetails(e);
            },
            newBanner(){
                this.$router.push({name:'admin.bannerAdsInfoAdd', params:{userId:this.userId}})
            },
            async edit(row){
                this.$router.push({name:'admin.bannerAdsInfoEdit', params:{userId:this.userId,id:row.id}})
            }
        }
    }
</script>

<style scoped>

</style>