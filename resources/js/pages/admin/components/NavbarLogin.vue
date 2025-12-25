<template>
    <header class="w-full fixed top-0 bg-gray-100 shadow-sm left-0 right-0 z-50">
        <div class="navbar-container">
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>
            <div class="col-span-12 md:col-span-6">
                <nav class="container mx-auto flex items-center justify-end">
                    <ul class="flex items-center visible md:visible">
                        <li>
                            <router-link to="/about" class="block text-xs text-gray-500 p-3 pl-4 pr-4">
                                {{$t('about_us')}}
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/feedback" class="block text-xs text-gray-500 p-3 pl-4 pr-4">
                                {{$t('service_3')}}
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/contact-us" class="block text-xs text-gray-500 p-3 pl-4 pr-4">
                                {{$t('get_help')}}
                            </router-link>
                        </li>
                    </ul>
                    <!--<language></language>-->
                    <locale-drop-down/>
                </nav>
            </div>
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>
        </div>
        <div class="navbar-container bg-white">
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>
            <div class="col-span-12 md:col-span-6">
                <div class="w-full bg-white items-center">
                    <nav class="container mx-auto flex flex-col lg:flex-row items-start lg:items-center mt-3">
                        <div class="logo-container">
                            <Logo href="/" :width="175" :height="35" logo-class="py-3 lg:mr-20"/>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>
        </div>

    </header>
</template>

<script>
    import LocaleDropDown from '../components/LocaleDropdown'
    import Logo from "../../../components/Logo";
    export default {
        name: "NavbarLogin",
        components: {Logo, LocaleDropDown}
    }
</script>

<style lang="scss" scoped>
    .logo-container {
        @apply flex justify-between items-center w-full lg:w-auto border-b md:border-b-0 lg:pr-0
        }
    .navbar-container {
        @apply grid grid-cols-12 md:grid-cols-8
        }
</style>