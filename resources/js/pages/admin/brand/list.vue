<template>
    <div class="flex flex-col">

        <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
            <div class="col-span-1">
                <button-blue :handle-click="newBrand">
                    Create New Brand
                </button-blue>
            </div>
            <div class="col-span-1 flex justify-end">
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
    import InputFilter from "../components/Filters/InputFilter";

    export default {
        name: "list",
        components: {InputFilter, Input, Pagination, ButtonRed, ButtonBlue, TableList},
        data() {
            return {
                name: '',
                columns: [
                    {name: 'id', text: '#'},
                    {name: 'name', text: 'Brand'},
                    {
                        text: 'Status',
                        render: (row, index) => {
                            if (row.active) {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>`
                            } else {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Disabled</span>`
                            }
                        }
                    }
                ],
                data: [],
                actions: [
                    {
                        text: '<i class="fas fa-edit"></i>',
                        class: '',
                        action: (row, index) => {
                            //take action
                            this.edit(row);
                        }
                    }
                ],
                links: [],
                sortFields: [
                    {text: 'Created', value: 'created_at'},
                    {text: 'Name', value: 'name'},
                ],
                filterFields: [
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                            {id: 1, value: "Active"},
                            {id: 0, value: "Inactive",}
                        ],
                        value: '',
                    },
                ],
                form_data: {count:20},
                paginationData:null
            }
        },
        async mounted() {
            await this.getBrands();
            await this.$store.dispatch('global/setLoading', false);
            await this.$store.dispatch('global/setAdminWrapper', true);
        },
        methods: {
            async getBrands(url = '') {
                // this.$store.dispatch('global/setLoading', true);
                await axios.post(url === '' ? '/api/admin/brands' : url, this.form_data).then(response => {
                    if (response.data.success) {
                        this.data = response.data.result.data;
                        this.links = response.data.result.links;

                        delete response.data.result.data;
                        this.paginationData = response.data.result;
                    } else {
                        console.log(response.data.message);
                    }
                }).catch(e => {
                    console.log(e)
                });

                this.$store.dispatch('global/setLoading', false)
            },
            async getLink(e) {
                await this.getBrands(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getBrands();
            },
            async edit(row) {
                this.$router.push({name: 'admin.brand.edit', params: {id: row.id}})
            },
            newBrand() {
                this.$router.push({name: 'admin.brand.add'});
            },
            getFilters(e) {
                console.log(e);
                this.form_data = e;
                this.form_data.count = 10;
                this.getBrands();
            }
        }
    }
</script>

<style scoped>

</style>