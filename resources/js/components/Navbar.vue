<template>
    <header class="w-full fixed top-0 bg-gray-100 shadow-sm left-0 right-0 z-50">

        <div class="w-full navbar-container">
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>
            <div class="col-span-12 md:col-span-6">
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
                    <locale-dropdown/>
                    <currency-drop-down/>
                </nav>
            </div>
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>
        </div>


        <div class="w-full bg-white navbar-container py-1">
            <div class="col-span-1 md:col-span-1 relative hidden md:block"></div>

            <div class="col-span-12 md:col-span-6 ">
                <nav class="container mx-auto flex flex-col lg:flex-row items-start lg:items-center">
                    <div class="logo-container">
                        <Logo href="/" :width="170" logo-class="py-3 lg:mr-20 "/>

                        <template v-if="!authenticated">
                            <label for="menu-toggle" class="visible lg:hidden cursor-pointer mt-2">
                                <Menu/>
                            </label>
                        </template>

                        <template v-if="authenticated">
                            <div class="relative w-full flex justify-end visible lg:hidden items-center ml-3">
                                <profile-drop-down extra-css="relative ml-3 visible lg:hidden"/>
                                <button-blue-light to="/dashboard/AdsFavorite" class="flex justify-center items-center visible lg:flex lg:hidden ml-2 mr-1 button-container">
                                    <favorite-round/>
                                </button-blue-light>

                                <label for="menu-toggle" class="cursor-pointer mt-2">
                                    <Menu/>
                                </label>
                            </div>

                        </template>
                    </div>

                    <input type="checkbox" class="hidden" id="menu-toggle"/>
                    <div class="hidden lg:flex lg:items-center w-full" id="menu">
                        <div class="flex-1 mr-0 lg:px-0 w-full mt-8 lg:mt-0">
                            <template v-if="!webAddress.includes('/dealers/catalog')">
                                <Search/>
                            </template>
                        </div>

                        <div class="flex justify-end  py-3 w-full lg:w-auto">
                            <template v-if="authenticated">
                                <!-- <button-blue v-show="user.user_type.id !== 1 || user.user_type.type !== 'Buyer'" class="mr-2" to="/dealer/firstAdForm">Create advertisement</button-blue> -->
                                <button-blue class="button-container ml-4 border-0 border-0  rounded-none" to="/advertisement/first-ad-form">
                                    {{$t('create_advertisement')}}
                                </button-blue>
                            </template>

                            <template v-if="!authenticated">
                                <button-blue class="button-container ml-4 border-0  rounded-none" to="/advertisement/first-ad-form">
                                    {{$t('create_advertisement')}}
                                </button-blue>

                                <button-blue-light class="button-container ml-4 border-0 rounded-none" to="/login">
                                    {{$t('sign_in')}}
                                </button-blue-light>
                            </template>
                        </div>
                    </div>
                    <template v-if="authenticated">
                        <div class="flex py-3">

                            <profile-drop-down extra-css="relative hidden ml-3"/>

                            <button-blue-light to="/dashboard/AdsFavorite" class="flex justify-center items-center lg:flex hidden ml-3 button-container">
                                <favorite-round/>
                            </button-blue-light>
                        </div>

                    </template>
                </nav>
            </div>

            <div class="col-span-1 md:col-span-1 hidden md:block">

            </div>
        </div>

    </header>
</template>

<script>
    import Logo from "./Logo.vue";
    import Search from "./Navbar/Search.vue";
    import ButtonBlue from "./Button/ButtonBlue.vue";
    import ButtonBlueLight from "./Button/ButtonBlueLight.vue";
    import Language from "./Language.vue";
    import {mapGetters} from "vuex";
    import ClickOutside from "vue-click-outside";
    import Menu from "./Svg/Menu";
    import ProfileDropDown from "./ProfileDropDown";
    import FavoriteInner from "./Svg/FavoriteInner";
    import LocaleDropdown from "./LocaleDropdown";
    import FavoriteRound from "./Svg/FavoriteRound";
    import CurrencyDropDown from "./CurrencyDropDown";

    export default {
        components: {
            CurrencyDropDown,
            FavoriteRound,
            LocaleDropdown,
            FavoriteInner,
            ProfileDropDown,
            Menu,
            Logo,
            Search,
            ButtonBlue,
            ButtonBlueLight,
            Language
        },
        data() {
            return {
                openDropDown: false,
                options: [
                    {
                        routeName: "settings.profile",
                        name: "My Profile",
                        image_url: ""
                    },
                    {
                        routeName: "dashboard.index",
                        name: "Dashboard",
                        image_url: ""
                    },
                    {
                        routeName: "login",
                        name: "Logout",
                        image_url: ""
                    }
                ],
                webAddress: window.location.href,
                open: true,
                selected: "profile"
            };
        },
        directives: {
            ClickOutside
        },
        methods: {
            async navigateRoute(option) {
                switch (option.name) {
                    case "Logout":
                        // Log out the user.
                        await this.$store.dispatch("auth/logout");
                        // Redirect to login.
                        await this.$router.push({name: "login"});
                        break;

                    case "Dashboard":
                        let dashboardRoute = "";
                        if (
                            this.user.user_type.id === 1 ||
                            this.user.user_type.type === "Buyer"
                        ) {
                            dashboardRoute = "dashboard.index";
                        } else if (
                            this.user.user_type.id === 2 ||
                            this.user.user_type.type === "Dealer"
                        ) {
                            dashboardRoute = "dashboard.index";
                        }
                        await this.$router.push({name: dashboardRoute});
                        break;

                    default:
                        await this.$router.push({name: option.routeName});
                        break;
                }

                this.openDropDown = false;
            }
        },
        computed: {
            ...mapGetters({
                authenticated: "auth/check",
                user: "auth/user",
                token: "auth/token"
            })
        }
    };
</script>
<style>
    #menu-toggle:checked + #menu {
        display: block;
    }
    .logo-container svg {
        @apply md:h-[2.5rem]
    }
</style>
<style lang="scss" scoped>
    .logo-container {
        @apply flex justify-between items-center w-full lg:w-auto border-b md:border-b-0 lg:pr-0
        }
    .navbar-container {
        @apply grid grid-cols-12 md:grid-cols-8
        }
    .button-container {
        @apply p-[0.98rem]
    }
</style>
