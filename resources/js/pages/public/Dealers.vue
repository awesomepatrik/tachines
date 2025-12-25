<template>
    <div class="grid grid-cols-4 gap-4 bg-white">
        <div class="col-span-4 flex flex-col">
            <h1 class="form-title">
                Our Dealers
            </h1>
        </div>
        <div class="col-span-4 flex flex-col m-3 justify-start">
            <div
                    v-for="dealer in dealers"
                    v-bind:key="dealer.id"
                    class="dealer-list"
                    @click="loadCatalog(dealer.slug)"
            >
                <div class="dealer-pic">
                    <profile-pic :img="dealer.photo_url"/>
                </div>
                <div class="col-span-11 flex-col ml-2">
                    <div class="grid grid-cols-1">
                        <div class="col-span-1 flex">
                            <h2 class="text-1xl font-bold font-headline text-[1.3rem]">{{ dealer.name }}</h2>
                        </div>
                        <div class="col-span-1 flex text-sm">
                            <span>{{ dealer.address }}</span>
                        </div>
                        <div class="col-span-1 flex text-sm">
                            <span>{{ dealer.country.name }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <infinite-loading @infinite="infiniteHandler" ref="InfiniteLoading">
        <span slot="no-more">
          <div class="flex justify-center -m-14 pb-10">
            <div class="my-10 pt-7">
              <span class="text-gray-600 text-center py-3">End of results</span>
            </div>
          </div>
        </span>
                <span slot="no-results">
          <div class="flex justify-center -m-14 pb-10">
            <div class="my-10">
              <span class="text-gray-600 text-center py-3">No result</span>
            </div>
          </div>
        </span>
            </infinite-loading>
        </div>
    </div>
</template>

<script>
    import InfiniteLoading from "vue-infinite-loading";
    import Input from "../../components/Fields/Input.vue";
    import DealerPlaceholder from "../../components/Svg/DealerPlaceholder.vue";
    import ButtonBlue from "../../components/Button/ButtonBlue";
    import CardThumb from "../../components/Card/CardThumb";
    import {mapGetters} from "vuex";
    import ProfilePic from '../../components/ProfilePic'

    export default {
        metaInfo() {
            return {
                title: 'Dealers',
                meta: [
                    {name: 'title', content: 'Dealers'},
                    {name: 'description', content: 'Tachines Dealers Page'},
                    {name: 'keywords', content: ''},
                    {property: 'og:title', content: 'Dealers'},
                    {property: 'og:description', content: 'Tachines Dealers Page'}
                ]

            }
        },
        components: {
            InfiniteLoading,
            ButtonBlue,
            Input,
            DealerPlaceholder,
            CardThumb,
            ProfilePic,
        },
        data: () => ({
            search: "",
            dealers: [],
            page: 1,
            form_data: {
                count: 10,
                name: "",
                type: 2
            },
        }),
        async mounted() {
            this.$store.dispatch("global/setLoading", true);
            this.form_data.name = this.keyword;
            this.$store.dispatch("global/setLoading", false);
        },

        created() {
            if (this.$refs.InfiniteLoading) {
                this.$refs.InfiniteLoading.stateChanger.reset();
            }
        },
        methods: {
            async searchInputs() {
                this.page = 1;
                this.dealers = [];
                await this.$store.dispatch("global/setLoading", true);
                await this.$refs.InfiniteLoading.stateChanger.reset();
                await this.$store.dispatch("global/setLoading", false);
            },

            async infiniteHandler($state) {
                var config = {
                    method: "post",
                    url: "/api/dealers?page=" + this.page,
                    headers: {
                        "Content-Type": "application/json",
                    },
                    data: JSON.stringify(this.form_data),
                };

                await axios(config)
                    .then((response) => {
                        if (response.data.result.data.length) {
                            this.page += 1;
                            this.dealers.push(...response.data.result.data);
                            $state.loaded();
                        } else {
                            $state.complete();
                        }
                    })
                    .catch((reason) => {
                        this.error = reason;
                    })
                    .finally(() => {
                        this.$store.dispatch("global/setLoading", false);
                    });
            },

            async loadCatalog(slug) {
                // this.$store.dispatch("global/setLoading", true);
                this.$router.push({name: "dealerCatalog", params: {slug: slug}});
            },
        },
        computed: {
            keyword() {
                return this.$store.state.advertisement.searchKeyword;
            },
            ...mapGetters({
                user: "auth/user",
            }),
        },
        watch: {
            keyword: async function (newValue, oldValue) {
                if (newValue !== oldValue) {
                    this.form_data.name = newValue;
                } else {
                    this.form_data.name = oldValue;
                }
                this.searchInputs();
            },
        },
    };
</script>

<style lang='scss' scoped>
.dealer-list {
    border-bottom: 1px solid #f3f3f3 !important
}
.dealer-list {
    @apply grid grid-cols-12 cursor-pointer p-1 my-2 transition-colors duration-200 border-transparent border 
}
.dealer-list {
    @apply hover:border-black #{!important}
}
.dealer-pic .user-pic {
    @apply w-full
}
</style>