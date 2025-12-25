<template>
    <div class="flex flex-col">

        <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
            <div class="col-span-1">

                <button-blue :handle-click="newCategory">
                    Create New Category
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

        <div class="col-span-1">
            <div class="flex justify-end mt-3" v-if="form_data.parent_id !== null">
                <ButtonBlue :handle-click="backToPrevious">Back</ButtonBlue>
            </div>
        </div>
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
                currentCategory: "Category Information",
                navCount: 0,
                columns: [
                    {name: "id", text: "#"},
                    {name: "name", text: "Category"},
                    {name: "order", text: "Order"},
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
                    {
                        text: "Subcategories",
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.viewItem(row);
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
                tableLabel: 'Category List',
                paginationData:null
            };
        },
        async beforeRouteEnter(to, from, next) {
            next((vm) => vm.loadData(to.params.id))
        },
        async beforeRouteUpdate(to, from, next) {
            this.loadData(to.params.id)
            next();
        },
        methods: {
            async loadData(id) {
                if (id) {
                    this.form_data.parent_id = id;
                    await this.getSubCategories();
                } else {
                    this.form_data.parent_id = null;
                    this.tableLabel = 'Category List';
                    await this.getCategories();
                }
                await this.$store.dispatch("global/setLoading", false);
                await this.$store.dispatch("global/setAdminWrapper", true);
            },
            async getCategories(url = "") {
                this.currentCategory = "Categories";
                // this.$store.dispatch("global/setLoading", true);
                await axios
                    .post(url === "" ? "/api/admin/categories" : url, this.form_data)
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
            async getSubCategories(url = "") {
                // this.$store.dispatch("global/setLoading", true);
                await axios
                    .post(url === "" ? "/api/admin/subcategories" : url, this.form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.data = response.data.result.data;
                            this.links = response.data.result.links;

                            if(response.data.result.data.length > 0){
                                this.tableLabel = response.data.result.data[0].main_category;
                            }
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
                await this.getCategories(e);
                window.scrollTo(0, 0);
            },
            search() {
                if (this.form_data.parent_id) {
                    this.getSubCategories()
                } else {
                    this.tableLabel = 'Category List';
                    this.getCategories();
                }

            },
            async edit(row) {
                this.$router.push({
                    name: "admin.category.edit",
                    params: {id: row.id},
                });
            },
            async viewItem(row) {
                this.currentCategory = "Category Information - " + row.name;
                this.tableLabel = row.name;
                this.$router.push({name: 'admin.categories.subcategories', params: {id: row.id}})
            },
            async backToPrevious() {
                this.$router.go(-1);
            },
            async newCategory() {
                this.$router.push({name: "admin.category.add"});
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