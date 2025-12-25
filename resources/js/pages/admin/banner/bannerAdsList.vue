<template>
    <div class="flex flex-col">
        <div class="grid grid-cols-1 lg:grid-cols-2 items-center">

            <div class="col-span-1">

                <button-blue :handle-click="newBanner">
                    New Banner
                </button-blue>

            </div>
            <div class="col-span-1 flex justify-end">
                <!--<user-filter-->
                        <!--@filters="getFilters"-->
                        <!--wrapper-class="w-full "-->
                <!--/>-->

                <input-filter
                        wrapper-class="mb-3 mt-3 w-full"
                        :filter-fields="filterFields"
                        :sort-fields="sortFields"
                        :value="name"
                        @input="getFilters"
                />
            </div>
        </div>


        <table-list :enable-select="false"
                    :columns="columns"
                    :data="data"
                    :actions="actions"
                    :pagination-links="links"
                    :pagination-data="paginationData"
                    @paginationClick="getLink"
                    label="Banners"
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
    import InputFilter from "../components/Filters/InputFilter";
    export default {
        name: "bannerAdsList",
        components: {InputFilter, UserFilter, Input, Pagination, ButtonRed, ButtonBlue, TableList},
        data(){
            return {
                name:'',
                columns:[
                    {name : 'id', text: '#'},
                    {
                        text:'Dealer',
                        render: (row, index) => {
                            return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full"
                                            src="${this.getDealerInfo(row).photo}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-gray-900">${this.getDealerInfo(row).name}</div>
                                        <div class="text-sm leading-5 text-gray-500">${this.getDealerInfo(row).email}</div>
                                    </div>
                                </div>`
                        }
                    },
                    {
                        text:'Banner',
                        render:(row,index) =>{
                            return `<div class="inline-flex w-12 h-12">
                                        <img class="w-12 h-12 object-contain" src="${row.banner_url}"/>
                                    </div>`
                        }
                    },
                    {name : 'name', text: 'Name'},
                    {name: 'position.position', text: 'Position'},
                    {
                        text: "Status",
                        render: (row, index) => {
                            if (row.active) {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>`;
                            } else {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Disabled</span>`;
                            }
                        },
                    },
                ],
                data:[],
                actions:[
                    {
                        text: '<i class="fas fa-edit"></i>',
                        action : (row, index) => {
                            //take action
                            this.edit(row);
                        }
                    }
                ],
                links:[],
                form:{
                    count:20,
                    type:2,
                },
                paginationData:null,
                sortFields: [
                    {text: 'Created', value: 'created_at'},
                ],
                filterFields: [
                    {
                        name: 'userId',
                        label: 'Dealer',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                        ],
                        value:'',
                    },
                    {
                        name: 'position_id',
                        label: 'Banner Position',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                        ],
                        value:'',
                    },
                ],
            }
        },
        async mounted(){
            await this.getBanners();
            await this.getDealers();
            await this.getBannerPositions();
            await this.$store.dispatch('global/setLoading', false);
        },
        methods :{
            async getBanners(url = ''){
                // this.$store.dispatch('global/setLoading',true);
                await axios.post(url === '' ? '/api/admin/bannerAds' : url, this.form).then(response =>{
                    if(response.data.success){
                        this.data = response.data.result.data;
                        this.links = response.data.result.links;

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
            async getDealers() {
                await axios.post('/api/dealerList')
                    .then((response) => {
                        this.filterFields[0].options = this.filterFields[0].options.concat(response.data.result);
                    })
                    .catch((reason) => {
                        this.error = reason;
                    });
            },
            async getBannerPositions() {
                await axios
                    .post("/api/admin/bannerPositions")
                    .then((response) => {
                        if (response.data.success) {
                            this.filterFields[1].options = this.filterFields[1].options.concat(response.data.result);
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
            },
            async getLink(e){
                await this.getDealers(e);
                window.scrollTo(0,0);
            },

            search(){
                this.getBanners();
            },

            async edit(row){
                this.$router.push({name:'admin.bannerAds.edit', params:{id:row.id}})
            },

            getFilters(e){
                this.form = e;
                this.getBanners();
            },
            getDealerInfo(row){
                if(row.dealer){
                    return {
                        photo : row.dealer.photo_url,
                        name: row.dealer.name,
                        email: row.dealer.email
                    }
                }else{
                    return {
                        photo : '',
                        name: '',
                        email: ''
                    }
                }

            },
            newBanner(){
                this.$router.push({name:'admin.bannerAds.add'})
            },
        }
    }
</script>

<style scoped>

</style>