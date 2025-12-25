<template>
    <input-filter
            :wrapper-class="wrapper"
            :filter-fields="filterFields"
            :sort-fields="sortFields"
            :value="searchValue"
            @input="getFilters"
    />
</template>

<script>
    import InputFilter from "./InputFilter";
    export default {
        name: "UserFilter",
        components: {InputFilter},
        props:{
            wrapperClass:{
                type: String,
                default: ''
            }
        },
        data(){
            return {
                searchValue: '',
                sortFields: [
                    {text: 'Created', value: 'created_at'},
                    {text: 'Name', value: 'first_name'},
                    {text: 'Company', value: 'company_name'},
                    {text: 'Email', value: 'email'},
                    {text: 'Address', value: 'address'}
                ],
                filterFields: [
                    {
                        name: 'name',
                        label: 'Name',
                        type: 'text',
                        value: '',
                    },
                    {
                        name: 'email',
                        label: 'Email',
                        type: 'text',
                        value: '',
                    },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        options:[
                            {id: "" , value: "ALL"},
                            {id: 1 , value: "Active"},
                            {id: 0 , value: "Inactive",}
                        ],
                        value: '',
                    }
                ],
            }
        },
        methods: {
            getFilters(e){
                this.$emit('filters', e);
            }
        },
        computed:{
            wrapper(){
                return 'w-full mb-5 mt-5 lg:mt-0' + this.wrapperClass
            }
        }
    }
</script>

<style scoped>

</style>