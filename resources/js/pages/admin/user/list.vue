<template>
    <div class="grid grid-cols-1">
        <div class="cols-span-1 flex w-full justify-end">
            <user-filter
                    @filters="getFilters"
                    wrapper-class="w-full lg:w-1/2"
            />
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
    import UserFilter from "../components/Filters/UserFilter";

    export default {
        name: "buyers",
        components: {UserFilter, InputFilter, Input, Pagination, ButtonRed, ButtonBlue, TableList},
        data() {
            return {
                columns: [
                    {name: 'id', text: '#'},
                    {
                        text: 'Name',
                        render: (row, index) => {
                            return `<div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full"
                                            src="${row.photo_url}"
                                            alt="">
                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm leading-5 font-medium text-gray-900">${row.name}</div>
                                        <div class="text-sm leading-5 text-gray-500">${row.email}</div>
                                    </div>
                                </div>`
                        }
                    },
                    {name: 'phone', text: 'Contact No.'},
                    {name: 'address', text: 'Address'},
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
                form_data:{count:20},
                paginationData:null
            }
        },
        async mounted() {
            await this.getUsers();
            await this.$store.dispatch('global/setLoading', false);
            await this.$store.dispatch('global/setAdminWrapper', true);
        },
        methods: {
            async getUsers(url = '') {
                // this.$store.dispatch('global/setLoading', true);
                await axios.post(url === '' ? '/api/admin/users' : url, this.form_data).then(response => {
                    if (response.data.success) {
                        this.data = response.data.result.data;
                        this.links = response.data.result.links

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
                await this.getUsers(e);
                window.scrollTo(0, 0);
            },
            search() {
                this.getUsers();
            },
            async edit(row) {
                this.$router.push({name: 'admin.user.edit', params: {slug: row.slug}})
            },
            getFilters(e){
                this.form_data = e;
                this.form_data.count = 10;
                this.getUsers();
            }
        }
    }
</script>

<style scoped>

</style>