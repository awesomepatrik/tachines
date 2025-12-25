<template>
    <div class="grid grid-cols-1">
        <h2 class="text-2xl mb-3 font-bold text-black flex w-full justify-end">{{ dealerName}}</h2>

        <!--<panel title="XML Feeds" wrapper-class="mb-10">-->
            <div class="flex flex-col w-full">
                <div class="flex justify-start mb-5">
                    <ButtonBlue :handle-click="newSetUp" extra-css="mt-3">New XML Feed Setup</ButtonBlue>
                    <ButtonBlueLight :handle-click="syncAll" extra-css="mt-3 ml-3">Sync All</ButtonBlueLight>
                </div>

                <div class="w-full mb-20">
                    <table-list :enable-select="false" :columns="columns" :data="items" :actions="actions" label="XML Feeds"></table-list>
                </div>

                <div class="w-full">
                    <div class="grid grid-cols-1 lg:grid-cols-2">
                        <div class="col-span-1"></div>
                        <div class="col-span-1 flex w-full justify-end">
                            <advertisement-filter @filters="getFilters"/>
                        </div>

                    </div>
                    <table-list :enable-select="false"
                                :columns="advertisement.columns"
                                :data="advertisement.data"
                                :actions="advertisement.actions"
                                :pagination-links="advertisement.links"
                                :pagination-data="advertisement.paginationData"
                                label="Advertisements"
                                @paginationClick="getLink"
                    />
                </div>
            </div>
        <!--</panel>-->

        <!--<panel title="Advertisements" wrapper-class="mt-5 mb-5">-->


        <!--</panel>-->

        <div class="flex justify-end items-center mt-8">
            <button-blue :handle-click="back" extra-css="mt-3">Back</button-blue>
        </div>
    </div>

</template>

<script>
    import TableList from "../../../components/Table/TableList";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonBlueLight from "../../../components/Button/ButtonBlueLight";
    import Input from "../../../components/Fields/Input";
    import Panel from "../../../components/Panel";
    import AdvertisementFilter from "../components/Filters/AdvertisementFilter";
    export default {
        name: "apiEngineSetup",
        components: {AdvertisementFilter, Panel, Input, ButtonBlueLight, ButtonBlue, TableList},
        data(){
            return {
                columns:[
                    {name : 'id', text : 'XML ID'},
                    {
                        text : 'XML Source' ,
                        render: (row, index) => {
                            return `<a href=${row.sync_url} target="_blank" class="text-sm leading-5 text-blue-500"> ${row.sync_url}</a>`
                        }
                    },
                    {name : 'frequency.frequency', text: 'Frequency'},
                    {name : 'sync_status', text: 'Sync Status'}
                ],
                items:[],
                actions:[
                    {
                        text: '<i class="fas fa-edit"></i>',
                        class: '',
                        action : (row, index) => {
                            //take action
                            this.editXML(row);
                        }
                    },
                    {
                        text: 'Sync',
                        class: '',
                        action : (row, index) => {
                            //take action
                            this.sync(row, index);
                        }
                    }
                ],
                userId: this.$route.params.userId,
                dealerName:'',
                form_data: {
                    filter: {
                        count: 10,
                        offset: 0,
                        "search-input": {
                            category_id: "",
                            country_id: "",
                            year_from: "",
                            year_to: "",
                            brand_id: "",
                            structure: "",
                            mileage: "",
                            advert_type: "",
                            price_from: "",
                            price_to: "",
                            user_id: "",
                            ad_type: "",
                            status:"",
                            parent: false,
                            parent_id:0
                        },
                        search: "",
                        sortValue: "",
                        sortOrder: "",
                        currency: "",
                        slug: ""
                    },
                },
                advertisement:{
                    columns:[
                        {
                            text : 'Advertisement', render:(row, index) =>{
                                return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10"
                                            src="${row.image_preview}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-blue-500"><a href="/vehicle/catalog/${this.cleanUserSlug(row)}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank">${row.brand.name}</a></div>
                                        <div class="text-sm leading-5 text-gray-500">${row.model}</div>
                                    </div>
                                </div>`
                            }
                        },
                        { name: 'user.name', text:'Dealer'},
                        { name: 'category.main_category', text:'Category'},
                        { name: 'category.name', text:'Sub Category'},
                        { name: 'year', text: 'Year'},
                        { name: 'refnr', text: 'Refnr'},
                        { name: 'original_price', text: 'Price'},
                        {
                            text: 'Status',
                            render: (row, index) =>{
                                if(row.active){
                                    return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>`
                                }else{
                                    return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Disabled</span>`
                                }

                            }
                        }
                    ],
                    data:[],
                    actions:[
                        {
                            render : (row, index) => {
                                //take action
                                return `<a href="/vehicle/catalog/${this.cleanUserSlug(row)}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank" class="text-sm leading-5 text-blue-500 hover:text-indigo-900 mb-2">
                                            <i class="fas fa-eye"></i>
                                        </a>`
                            }
                        },
                        {
                            text: '<i class="fas fa-edit"></i>',
                            action:(row,index) =>{
                                this.editAd(row)
                            }
                        }

                    ],
                    links:[],
                    paginationData:null
                }
            }
        },
        async mounted(){
            // this.$store.dispatch('global/setLoading', true);
            await this.getDealer()
            await this.refreshData();
            this.$store.dispatch('global/setLoading', false)
        },
        methods :{
            cleanUserSlug(row){
                if(row.user !== null){
                    return row.user.slug;
                }else{
                    return '';
                }
            },
            async getDealer(){
                await axios.post('/api/users',{id:this.userId}).then(response => {
                    if(response.data.success){
                        this.dealerName = response.data.result.name;
                        this.form_data.filter.slug = response.data.result.slug;
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e =>{
                    console.log(e);
                })
            },
            async getXmlFeedDetails(){
                await axios.post('/api/admin/xmlFeedDetails',{userId: this.userId}).then(response =>{
                    if(response.data.success){
                        this.items = response.data.result;
                    }
                })
            },
            newSetUp(){
                this.$router.push({name:'admin.xmlFeedSetup',params:{userId:this.userId}})
            },
            async editXML(row){
                this.$router.push({name:'admin.xmlFeedSetupEdit', params:{userId:this.userId,xmlId:row.id}})
            },
            async getAdvertisements(url = ''){
                // await this.$store.dispatch('global/setLoading',true);
                await axios.post(url === '' ? '/api/admin/ads' : url,this.form_data).then(response =>{
                    if(response.data.success){
                        this.advertisement.data = response.data.result.data;
                        this.advertisement.links = response.data.result.links

                        delete response.data.result.data;
                        this.advertisement.paginationData = response.data.result;
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e =>{
                    console.log(e);
                });
                await this.$store.dispatch('global/setLoading',false);
            },
            getLink(e){
                this.getAdvertisements(e);
            },
            async search(){
                this.getAdvertisements();
            },
            async editAd(row){
                this.$router.push({name:'admin.advertisement.edit',params:{slug: row.slug}})
            },
            back(){
                this.$router.push({name:'admin.xmlFeedList'})
            },
            async refreshData(){
                await this.getXmlFeedDetails();
                await this.getAdvertisements();
                await this.$store.dispatch('global/setLoading',false);
            },
            async sync(row,index){
                this.items[index].sync_status = 'Syncing...';
                await this.$store.dispatch('global/setLoading', true);
                await axios.post('/api/reprocess', {id:row.id}).then(async response =>{
                    let type = 'info';
                    if(response.data.success)
                        type = 'info';
                    else
                        type = 'error';

                    await this.refreshData();

                    this.$toast.open({
                        message:
                            `<h2>Message</h2> <p>${response.data.message}</p> `,
                        type: type,
                        position: "top-right",
                    });

                    this.items[index].sync_status = response.data.result.output;
                }).catch(async e =>{
                    console.log(e);
                    await this.$store.dispatch('global/setLoading', false);
                });

            },
            async syncAll(){
                let that = this;
                let promises =[];
                await this.$store.dispatch('global/setLoading',true);

                this.items.forEach(function(item,index){
                    that.items[index].sync_status = 'Syncing...';
                    promises.push(
                         axios.post('/api/reprocess', {id:item.id}).then(response =>{
                            that.items[index].sync_status = response.data.result.output;
                        })
                    );
                });

                Promise.all(promises).then( async () =>{
                    await this.refreshData();
                    this.$toast.open({
                        message:
                            `<h2>Message</h2> <p>Successfully sync all xml feeds!</p> `,
                        type: 'success',
                        position: "top-right",
                    });
                })

            },
            getFilters(e){
                this.form_data.filter.search = e.search;
                this.form_data.filter.sortValue = e.sortValue;
                this.form_data.filter.sortOrder = e.sortOrder;
                this.form_data.filter["search-input"].user_id = e.user_id;
                this.form_data.filter["search-input"].ad_type = e.ad_type;
                this.form_data.filter["search-input"].status = e.status;


                if (e.subcategory === ''){
                    this.form_data.filter["search-input"].category_id = e.category_id;
                    this.form_data.filter["search-input"].parent = true;
                }else{
                    this.form_data.filter["search-input"].parent = false;
                    this.form_data.filter["search-input"].category_id = e.subcategory;
                }

                this.search();
            },
        }
    }
</script>

<style scoped>

</style>