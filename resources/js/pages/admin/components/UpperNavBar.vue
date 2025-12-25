<template>
    <header class="w-full fixed top-0 bg-white shadow-sm left-0 right-0 z-50">
        <nav class="container mx-auto flex items-center justify-end">
            <ul class="flex items-center visible md:visible">
                <li>
                    <router-link to="/about" class="block text-xs text-gray-500 p-3 pl-4 pr-4">{{$t('about_us')}}</router-link>
                </li>
                <li>
                    <router-link to="/feedback" class="block text-xs text-gray-500 p-3 pl-4 pr-4">
                        {{$t('service_3')}}
                    </router-link>
                </li>
                <li>
                    <router-link to="/contact-us" class="block text-xs text-gray-500 p-3 pl-4 pr-4">{{$t('get_help')}}</router-link>
                </li>
            </ul>
            <!--<language></language>-->
            <locale-drop-down/>
        </nav>
    </header>
</template>

<script>
    import LocaleDropDown from '../components/LocaleDropdown'
    export default {
        name: "UpperNavBar",
        components:{ LocaleDropDown}
    }
</script>

<style scoped>

</style>