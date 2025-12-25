<template>
    <div class="flex flex-col justify-center items-center bg-white p-10">
        <h1 class="form-title">
            {{$t('about_us_header')}}
        </h1>

        <div class="text-center w-1/2">
            <h3 class="text-lg font-semibold">
                {{$t('about_us_description')}}
            </h3>
        </div>

        <div class="w-1/2 mt-16">
            <span class="text-sm font-semibold">{{$t('tachines_offers')}}:</span>
            <ul class="list-disc text-sm font-semibold ml-10">
                <li class="mb-2">{{$t('tachines_offers1')}}</li>
                <li class="mb-2">{{$t('tachines_offers2')}}</li>
                <li class="mb-2">{{$t('tachines_offers3')}}</li>
                <li class="mb-2">{{$t('tachines_offers4')}}</li>
            </ul>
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