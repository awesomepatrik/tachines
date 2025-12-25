<template>
    <div class="grid grid-cols-1 bg-white p-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-3">
            <div class="col-span-1 flex w-full items-end">
                <Input
                        :key-enter="search"
                        v-model="form_data.search"
                        type="text"
                        wrapper-class="w-full"
                        id="txtSearch"
                        label="Search"
                />
                <div class="flex ml-3 h-full buttons-user-dashboard">
                    <button-black :handle-click="search">
                        Search
                    </button-black>
                </div>
            </div>

            <div class="col-span-1 flex justify-end items-end w-full buttons-user-dashboard">
                <button-blue extra-css="h-full flex items-center" to="/advertisement/first-ad-form">
                    Create advertisement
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
    import TableList from "../../components/Table/TableList";
    import ButtonBlue from "../../components/Button/ButtonBlue";
    import ButtonBlack from "../../components/Button/ButtonBlack";
    import ButtonRed from "../../components/Button/ButtonRed";
    import Pagination from "../../components/Pagination";
    import Input from "../../components/Fields/Input";

    export default {
        name: "AdsFavorite",
        components: {Input, Pagination, ButtonRed, ButtonBlue, ButtonBlack, TableList},
        data() {
            return {
                name: "",
                columns: [
                    {
                        text: "Advertisement",
                        render: (row, index) => {
                            return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10"
                                            src="${row.advertisements.image_preview}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-blue-500">
                                            <a href="/vehicle/catalog/${row.advertisements.user.slug}/${row.advertisements.category.main_category_slug}/${row.advertisements.category.slug}/${row.advertisements.slug}" target="_blank">${row.advertisements.brand.name}</a>
                                        </div>
                                        <div class="text-sm leading-5 text-gray-500">${row.advertisements.model}</div>
                                    </div>
                                </div>`;
                        },
                    },
                    {name: "advertisements.user.name", text: "Dealer"},
                    {name: "advertisements.category.name", text: "Category"},
                    {name: "advertisements.subcategory.name", text: "Sub Category"},
                    {name: "advertisements.year", text: "Year"},
                    {name: "advertisements.refnr", text: "Refnr"},
                    {name: "advertisements.original_price", text: "Price"},
                    {
                        text: "Status",
                        render: (row, index) => {
                            if (row.advertisements.active) {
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
                        render: (row, index) => {
                            //take action
                            return `<a href="/vehicle/catalog/${row.advertisements.user.slug}/${row.advertisements.category.main_category_slug}/${row.advertisements.category.slug}/${row.advertisements.slug}" target="_blank" class="text-sm leading-5 text-blue-500 hover:text-indigo-900 mb-2"> View</a>`;
                        },
                    },
                    {
                        text: "Unlike",
                        class: "",
                        action: (row, index) => {
                            //take action
                            this.actionPost(row.id);
                        },
                    },
                ],
                links: [],
                current_link: "",
                form_data: {
                    search: "",
                    count: 10,
                },
            };
        },
        async mounted() {
            await this.getFavoriteAds();
            this.$store.dispatch("global/setLoading", false);
        },
        methods: {
            async actionPost(id) {
                this.$store.dispatch("global/setLoading", true);
                await axios
                    .delete("/api/favorites/" + id)
                    .then((response) => {
                        if (response.data.success) {
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((e) => {
                        console.log(e);
                    });
                this.getFavoriteAds(this.current_link);
                this.$store.dispatch("global/setLoading", false);
            },

            async getFavoriteAds(url = "") {
                await axios
                    .post(url === "" ? "/api/favorites" : url, this.form_data)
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
                this.current_link = e;
                await this.getFavoriteAds(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getFavoriteAds();
            },
        },
    };
</script>

<style scoped>
</style>
