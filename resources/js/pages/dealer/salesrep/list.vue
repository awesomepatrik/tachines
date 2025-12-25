<template>
    <div class="grid grid-cols-1 p-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-3">
            <div class="col-span-1 flex w-full items-end">
                <Input
                        :key-enter="search"
                        v-model="form_data.name"
                        type="text"
                        wrapper-class="w-full"
                        id="searchName"
                        label="Search"
                />
                <div class="flex ml-3 h-full buttons-user-dashboard">
                    <button-black :handle-click="search">
                        Search
                    </button-black>
                </div>
            </div>

            <div class="col-span-1 flex justify-end items-end w-full buttons-user-dashboard">
                <button-blue :handle-click="newCategory" extra-css="h-full flex items-center">
                    Add New Sales Representative
                </button-blue>
            </div>
        </div>
        <table-list
                :enable-select="false"
                :columns="columns"
                :data="data"
                :actions="actions"
                :pagination-links="links"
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
    import Transport from "../../../components/Svg/Transport";
    import Panel from "../../../components/Panel";
    import ButtonBlack from "../../../components/Button/ButtonBlack";

    export default {
        name: "list",
        components: {
            ButtonBlack,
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
                columns: [
                    {name: "id", text: "ID"},
                    {
                        text: "Is Standard",
                        render: (row, index) => {
                            if (row.is_standard) {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Yes</span>`;
                            } else {
                                return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-200 text-gray-800">No</span>`;
                            }
                        },
                    },
                    {name: "name", text: "Name"},
                    {name: "email", text: "Email Address"},
                    {name: "phone", text: "Phone No."},
                    {name: "mobile_no", text: "Mobile No."},
                    {name: "cvr_no", text: "CVR No."},
                    {name: "corporation", text: "Corporation"},
                ],
                data: [],
                actions: [
                    {
                        text: "Edit",
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.edit(row);
                        },
                    },
                    {
                        text: "Delete",
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.delete(row);
                        },
                    },
                ],
                links: [],
                current_link: "",
                form_data: {
                    count: 10,
                    name: this.name,
                },
            };
        },
        async mounted() {
            await this.getSalesReps();
            await this.$store.dispatch("global/setLoading", false);
            await this.$store.dispatch("global/setAdminWrapper", true);
        },
        methods: {
            async getSalesReps(url = "") {
                await axios
                    .post(url === "" ? "/api/salesreps" : url, this.form_data)
                    .then((response) => {
                        if (response.data.success) {
                            this.data = response.data.result.data;
                            this.links = response.data.result.links;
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
                await this.getSalesReps(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getSalesReps();
            },
            async edit(row) {
                this.$router.push({
                    name: "buyer.salesrep.edit",
                    params: {id: row.id},
                });
            },
            async delete(row) {
                this.$store.dispatch("global/setLoading", true);
                await axios
                    .delete("/api/salesrep/" + row.id)
                    .then((response) => {
                        if (response.data.success) {
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
                this.getSalesReps(this.current_link);
                this.$store.dispatch("global/setLoading", false);
            },
            async newCategory() {
                this.$router.push({name: "buyer.salesrep.add"});
            },
        },
    };
</script>