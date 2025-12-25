<template>
    <div class="transition-color duration-100 ease-in-out w-full flex justify-between relative">
        <input
                @focus="focused = true"
                @blur="focused = false"
                v-model="searchKeyword"
                @keyup.enter="search"
                class="max-h-[49px] font-headline transition-color duration-150 ease-in-out outline-none placeholder-gray-900 font-bold transition-color p-2 py-4 rounded-none text-sm w-full border-b border-l border-t border-r -m-px -mr-36 ring-transparent border-gray-500 focus:border-gray-700 focus:outline-none "
                :placeholder="$t('what_are_you_looking_for')"
        />
        <button-black v-bind:handle-click="search" class="text-[0.9rem] px-5 ml-2.5 border-0 rounded-none absolute right-0 top-0">
            {{$t('search')}}
        </button-black>
    </div>
</template>

<script>
    import ButtonBlack from "../Button/ButtonBlack.vue";
    import {mapGetters} from  'vuex'

    export default {
        components: { ButtonBlack },
        data(){
            return {
                focused: false,
                searchKeyword: ""
            }
        },
        mounted(){
            if(this.$route.query.search){
                this.searchKeyword = this.$route.query.search
            }else{
                this.searchKeyword = '';
            }
        },
        created(){
            if(this.$route.query.search){
                this.searchKeyword = this.$route.query.search
            }else{
                this.searchKeyword = '';
            }
        },
        methods: {
            setKeyword(){
                this.searchKeyword = '';
            },
            async search() {
                await this.$store.dispatch(
                    "advertisement/setSearchKeyword",
                    this.searchKeyword
                );
            }
        },
        computed: {
            ...mapGetters({
                keyword :'advertisement/searchKeyword'
            }),
        }
    };
</script>

<style scoped>
    input:focus::placeholder {
        color: transparent;
    }
</style>
