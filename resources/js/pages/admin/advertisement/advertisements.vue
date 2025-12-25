<template>

    <div class="flex flex-col">
        <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
            <div class="col-span-1">
                <button-blue to="/admin/advertisement">
                    New Advertisement
                </button-blue>
            </div>
            <div class="col-span-1 flex w-full justify-end">
                <advertisement-filter @filters="getFilters"/>
            </div>

        </div>

        <table-list :enable-select="false"
                    :columns="columns"
                    :data="data"
                    :actions="actions"
                    :pagination-links="links"
                    :pagination-data="paginationData"
                    @paginationClick="getLink"
                    label="Advertisement List"
        >

        </table-list>

        <plain-modal :showing="deleteModal" @close="deleteModal = false">
            <!--body-->
            <div class="text-center p-5 flex-auto justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 -m-1 flex items-center text-red-500 mx-auto"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 flex items-center text-red-500 mx-auto"
                     viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                          d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                          clip-rule="evenodd"/>
                </svg>
                <h2 class="text-xl font-bold py-4 ">Are you sure?</h2>
                <p class="text-sm text-gray-500 px-8">Do you really want to remove this advertisement?</p>
            </div>
            <!--footer-->
            <div class="p-3  mt-2 text-center space-x-4 md:block">
                <button @click="deleteModal = !deleteModal" class="mb-2 md:mb-0 bg-white px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-gray-600 rounded-full hover:shadow-lg hover:bg-gray-100">
                    Cancel
                </button>
                <button @click="removeAd" class="mb-2 md:mb-0 bg-red-500 border border-red-500 px-5 py-2 text-sm shadow-sm font-medium tracking-wider text-white rounded-full hover:shadow-lg hover:bg-red-600">
                    Delete
                </button>
            </div>
        </plain-modal>
    </div>



</template>

<script>
    import TableList from "../../../components/Table/TableList";
    import ButtonBlue from "../../../components/Button/ButtonBlue";
    import ButtonRed from "../../../components/Button/ButtonRed";
    import Pagination from "../../../components/Pagination";
    import Input from "../../../components/Fields/Input";
    import AdvertisementFilter from "../components/Filters/AdvertisementFilter";
    import PlainModal from "../../../components/Modal/PlainModal";
    export default {
        name: "advertisements",
        components: {PlainModal, AdvertisementFilter, Input, Pagination, ButtonRed, ButtonBlue, TableList},
        data(){
            return {
                form_data: {
                    filter: {
                        count: 20,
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
                    },
                },
                columns:[
                    { name: 'id', text:'#'},
                    {
                        text : 'Advertisement', render:(row, index) => {
                            return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10"
                                            src="${row.image_preview}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-blue-500">
                                            <a href="/vehicle/catalog/${this.cleanUserSlug(row)}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank">${row.brand.name}</a>
                                        </div>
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
                paginationData:{},
                actions:[
                    {
                        render : (row, index) => {
                            //take action
                            return `<a href="/vehicle/catalog/${this.cleanUserSlug(row)}/${row.category.main_category_slug}/${row.category.slug}/${row.slug}" target="_blank" class="text-sm leading-5 text-blue-400 hover:text-indigo-900 mb-2">
                                        <i class="fas fa-eye"></i>
                                    </a>`
                        }
                    },
                    {
                        text: '<i class="fas fa-trash"></i>',
                        action: async (row,index) =>{
                            this.confirmDelete(row)
                        }
                    },
                    {
                        text: '<i class="fas fa-edit"></i>',
                        action: async (row,index) =>{
                            this.edit(row)
                        }
                    }

                ],
                links:[],
                deleteModal:false,
                deleteItemId:null

            }
        },
        async mounted(){
            await this.getAdvertisements();
            await this.$store.dispatch('global/setLoading', false);
            await this.$store.dispatch('global/setAdminWrapper',true);
        },
        methods :{
            cleanUserSlug(row){
                if(row.user !== null){
                    return row.user.slug;
                }else{
                    return '';
                }
            },
            async getAdvertisements(url = ''){
                await axios.post(url === '' ? '/api/admin/ads' : url,this.form_data).then(response =>{
                    if(response.data.success){
                        this.data = response.data.result.data;
                        this.links = response.data.result.links;

                        delete response.data.result.data;
                        this.paginationData = response.data.result;
                    }else{
                        console.log(response.data.message);
                    }
                }).catch(e =>{
                    console.log(e);
                })
                await this.$store.dispatch('global/setLoading',false);
            },
            async search(){
                this.getAdvertisements();
            },
            getLink(e){
                this.getAdvertisements(e);
            },
            getFilters(e){
                this.form_data.filter.search = e.search;
                this.form_data.filter.sortValue = e.sortValue;
                this.form_data.filter.sortOrder = e.sortOrder;
                this.form_data.filter["search-input"].user_id = e.user_id;
                this.form_data.filter["search-input"].ad_type = e.ad_type;
                this.form_data.filter["search-input"].status = e.status;
                this.form_data.filter["search-input"].brand_id = e.brand_id;

                if (e.subcategory === ''){
                    this.form_data.filter["search-input"].category_id = e.category_id;
                    this.form_data.filter["search-input"].parent = true;
                }else{
                    this.form_data.filter["search-input"].parent = false;
                    this.form_data.filter["search-input"].category_id = e.subcategory;
                }

                this.search();
            },
            async edit(row){
                this.$router.push({name:'admin.advertisement.edit',params:{slug: row.slug}})
            },
            confirmDelete(item){
                this.deleteModal = true;
                this.deleteItemId = item.id;
            },
            async removeAd(){
                await this.$store.dispatch('global/setLoading', true);
                await axios.delete('/api/dealer/ads/'+this.deleteItemId).then(async response =>{
                    if(response.data.success){
                        this.$toast.open({
                            message: `<div class="flex w-48"><h2>Success!</h2> <p>${response.data.message}</p>\</div>`,
                            type: "success",
                            position: "top-right",
                        });
                        await this.getAdvertisements();
                        this.deleteModal = false;
                    }else{
                        this.$toast.open({
                            message: `<h2>Error!</h2> <p>${response.data.message}</p>`,
                            type: "error",
                            position: "top-right",
                        });
                    }
                }).catch(e =>{
                    this.$toast.open({
                        message: `<h2>Error!</h2> <p>${e}</p>`,
                        type: "error",
                        position: "top-right",
                    });
                });
                this.removeSalesRepModal = false;
                await this.$store.dispatch('global/setLoading', false);
            }
        }
    }
</script>

<style scoped>

</style>