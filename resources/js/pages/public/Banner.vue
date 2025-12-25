<template>
    <div class="flex flex-col justify-center items-center bg-white p-10">
        <h1 class="form-title">
            {{$t('buy_a_banner')}}
        </h1>

        <div class="text-center w-1/2 mb-20">
            <p class="text-md font-semibold">
                {{$t('buy_a_banner1')}}
            </p>

            <br>
            <p class="text-md font-semibold">
                {{$t('buy_a_banner2')}}
            </p>
        </div>

    </div>
</template>

<script>
    export default {
        name: "About",
        mounted(){
            this.$store.dispatch('global/setLoading',false);
        }
    }
</script>

<style scoped>

</style>