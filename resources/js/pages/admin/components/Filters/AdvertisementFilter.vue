<template>
    <input-filter wrapper-class="mb-5 mt-5 lg:mt-0 w-full"
                  :filter-fields="filterFields"
                  :sort-fields="sortFields"
                  :value="searchValue"
                  @input="getFilters"
                  @inputCategory="getCategory"
    />
</template>

<script>
    import InputFilter from "./InputFilter";
    export default {
        name: "AdvertisementFilter",
        components: {InputFilter},
        data(){
            return {
                form_data: {
                    filter: {
                        "search-input": {
                            parent: false,
                        },
                    },
                },
                searchValue:'',
                sortFields: [
                    {text: 'Created', value: 'advertisements.created_at'},
                    {text: 'Brand', value: 'brands.name'},
                    {text: 'Dealer', value: 'users.company_name'},
                    {text: 'Category', value: 'categories.main_category'},
                    {text: 'Sub Category', value:'categories.name'},
                    {text: 'Year', value: 'year'},
                    {text: 'Refnr', value: 'refnr'},
                    {text: 'Price', value : 'price'}
                ],
                filterFields:[
                    {
                        name: 'user_id',
                        label: 'Dealer',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                        ],
                        value:'',
                    },
                    {
                        name: 'ad_type',
                        label: 'Advertisement Type',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                            {id: 0, value: "Leje/Rental"},
                            {id: 1, value: "Leasing/Leasing"},
                            {id: 2, value: "Salg/Sale"},
                        ],
                        value: ''
                    },
                    {
                        name: 'brand_id',
                        label: 'Brand',
                        type: 'select',
                        options: [],
                        value:'',
                    },
                    {
                        name: 'category_id',
                        label: 'Categories',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                        ],
                        value:'',
                    },
                    {
                        name: 'subcategory',
                        label: 'Sub Categories',
                        type: 'select',
                        options: [
                        ],
                        value:'',
                    },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                            {id: 1, value: "Active"},
                            {id: 0, value: "Inactive"}
                        ],
                        value: ''
                    },
                ]
            }
        },
        async created(){
            await this.getDealers();
            await this.getCategories();
            await this.getBrands();
        },
        methods:{
            async getDealers() {
                await axios.post('/api/dealerList')
                    .then((response) => {
                        this.filterFields[0].options = this.filterFields[0].options.concat(response.data.result);
                    })
                    .catch((reason) => {
                        this.error = reason;
                    });
            },
            async getCategory(e){
                this.form_data.filter["search-input"].parent = true;
                await this.getSubCategories(e.category_id)
            },
            async getCategories() {
                let config = {
                    method: "post",
                    url: "/api/groupAds",
                    headers: {
                        "Content-Type": "application/json",
                    }
                };

                await axios(config)
                    .then((response) => {
                        this.filterFields[3].options = this.filterFields[3].options.concat(response.data.result.categories);
                    })
                    .catch((reason) => {
                        console.log(reason);
                    }).finally(() => {
                    });

            },
            async getSubCategories(parentId = 0) {
                this.form_data.filter["search-input"].category_id = parentId;
                let config = {
                    method: "post",
                    url: "/api/categoriesByFilters",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify(this.form_data),
                };
                this.filterFields[4].selected = 'ALL';
                await axios(config)
                    .then(async (response) => {
                        this.filterFields[4].options = response.data.result;

                    })
                    .catch((reason) => {
                        console.log(reason);
                    });

            },
            async getBrands(){
                await axios.post('/api/brands').then(response =>{
                    if(response.data.success){
                        this.filterFields[2].options = response.data.result;
                    }
                }).catch(error =>{
                    console.log(error)
                })
            },
            getFilters(e){
                this.$emit('filters', e);
            },
        }
    }
</script>

<style scoped>

</style>