<template>
    <div class="flex flex-col">

        <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
            <div class="col-span-1">

                <button-blue :handle-click="newSalesRep">
                    New Sales Representative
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

        <table-list
                :enable-select="false"
                :columns="columns"
                :data="data"
                :actions="actions"
                :pagination-links="links"
                :pagination-data="paginationData"
                @paginationClick="getLink"
                :label="tableLabel"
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
    import Transport from "../../../components/Svg/Transport";
    import Panel from "../../../components/Panel";
    import InputFilter from "../components/Filters/InputFilter";

    export default {
        name: "list",
        components: {
            InputFilter,
            Transport,
            Input,
            Pagination,
            ButtonRed,
            ButtonBlue,
            TableList,
            Panel,
        },
        data() {
            return {
                name: "",
                navCount: 0,
                columns: [
                    {name: "id", text: "#"},
                    {name: "is_standard_value", text:"Is standard "},
                    {name: "dealer.name", text: "Dealer"},
                    {name: "name", text: "Sales Representative"},
                    {name: "email", text: "Email"},
                    {name: "phone", text: "Phone"},
                    {name: "mobile_no", text: "Mobile"},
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
                data: [],
                actions: [
                    {
                        text: '<i class="fas fa-edit"></i>',
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.edit(row);
                        },
                    },
                ],
                links: [],
                form_data: {
                    count: 20,
                    name: this.name,
                    parent_id: "",
                },
                sortFields: [
                    {text: 'Created', value: 'created_at'},
                    {text: 'Name', value: 'name'},
                ],
                filterFields: [
                    {
                        name: 'dealer',
                        label: 'Dealer',
                        type: 'select',
                        options: [
                            {id: "", value: "ALL"},
                        ],
                        value:'',
                    },
                    {
                        name: 'name',
                        label: 'Name',
                        type: 'text',
                        value:''
                    },
                    {
                        name: 'email',
                        label: 'Email',
                        type: 'text',
                        value: ''
                    },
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
                tableLabel: 'Sales Representative List',
                paginationData:null
            };
        },
        async beforeRouteEnter(to, from, next) {
            next((vm) => vm.loadData())
        },
        async beforeRouteUpdate(to, from, next) {
            this.loadData()
            next();
        },
        methods: {
            async loadData() {
                await this.getSalesRep();
                await this.getDealers();
                await this.$store.dispatch("global/setLoading", false);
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
            async getSalesRep(url = "") {
                this.currentCategory = "Categories";
                // this.$store.dispatch("global/setLoading", true);
                await axios
                    .post(url === "" ? "/api/admin/salesrep" : url, this.form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.data = response.data.result.data;
                            this.links = response.data.result.links;
                            delete response.data.result.data;
                            this.paginationData = response.data.result;
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });

                this.$store.dispatch("global/setLoading", false);
            },
            async getLink(e) {
                await this.getSalesRep(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getSalesRep();
            },
            async edit(row) {
                this.$router.push({
                    name: "admin.salesrepresentative.edit",
                    params: {id: row.id},
                });
            },
            async viewItem(row) {
                this.currentCategory = "Category Information - " + row.name;
                this.tableLabel = row.name;
                this.$router.push({name: 'admin.categories.subcategories', params: {id: row.id}})
            },
            async newSalesRep() {
                this.$router.push({name: "admin.salesrepresentative.add"});
            },
            getFilters(e) {
                this.form_data = e;
                this.form_data.count = 10;
                this.search();
            }
        },
    };
</script>

<style scoped>
</style>