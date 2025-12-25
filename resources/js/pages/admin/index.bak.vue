<template>
    <div class="bg-gray-100 font-family-karla flex">
        <aside class="relative bg-sidebar h-screen w-64 hidden sm:block shadow-xl">
            <div class="p-6">
                <!--<a href="/" class="text-white text-3xl font-semibold uppercase hover:text-gray-300">Admin</a>-->
                <logodark href="/" :width="205" :height="50" logo-class="py-3 lg:mr-20"/>
                <button @click="newAdvertisement" class="w-full bg-white cta-btn font-semibold py-2 mt-5 rounded-br-lg rounded-bl-lg rounded-tr-lg shadow-lg hover:shadow-xl hover:bg-gray-300 flex items-center justify-center">
                    <i class="fas fa-plus mr-3"></i> Advertisement
                </button>
            </div>
            <nav class="text-white text-base font-semibold pt-3">
                <router-link to="/admin/dashboard" class="flex items-center hover:opacity-100 text-white py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.dashboard')">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </router-link>
                <router-link to="/admin/advertisements" class="flex items-center text-white hover:opacity-100 py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.advertisements')">
                    <i class="fas fa-sticky-note mr-3"></i>
                    Advertisements
                </router-link>
                <router-link to="/admin/users" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.users')">
                    <i class="fas fa-table mr-3"></i>
                    Users
                </router-link>
                <router-link to="/admin/brands" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.brands')">
                    <i class="fas fa-align-left mr-3"></i>
                    Brands
                </router-link>
                <router-link to="/admin/categories" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.categories')">
                    <i class="fas fa-tablet-alt mr-3"></i>
                    Categories
                </router-link>
                <router-link to="/admin/xml-feed-list" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.xmlFeedList')">
                    <i class="fas fa-calendar mr-3"></i>
                    XML Feeds
                </router-link>
                <router-link to="/admin/banner-ads-list" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item" :class="getSidebarTabClass('admin.bannerAdsList')">
                    <i class="fas fa-calendar mr-3"></i>
                    Banners
                </router-link>

            </nav>
            <a href="#" class="absolute w-full text-xl upgrade-btn bottom-0 active-nav-link text-white flex items-center justify-center py-4">
                Admin
            </a>
        </aside>

        <div class="w-full flex flex-col h-screen overflow-y-hidden">
            <!-- Desktop Header -->
            <header class="w-full items-center bg-white py-2 px-6 hidden sm:flex shadow-sm">
                <div class="w-1/2"></div>
                <div class="relative w-1/2 flex justify-end" v-click-outside="closeToggle">
                    <button @click="toggleOpen = !toggleOpen" class="realtive z-10 w-12 h-12 rounded-full overflow-hidden border-4 border-gray-400 hover:border-gray-300 focus:border-gray-300 focus:outline-none">
                        <img :src="user.photo_url">
                    </button>
                    <button v-if="toggleOpen" @click="toggleOpen = false" class="h-full w-full fixed inset-0 cursor-default"></button>
                    <div v-if="toggleOpen" class="absolute w-32 bg-white rounded-lg shadow-lg py-2 mt-16">
                        <a href="#" class="block px-4 py-2 account-link hover:text-white">Account</a>
                        <a href="#" @click.prevent="logout" class="block px-4 py-2 account-link hover:text-white">Sign Out</a>
                    </div>
                </div>
            </header>

            <!-- Mobile Header & Nav -->
            <header  class="w-full bg-sidebar px-6 sm:hidden">
                <div class="flex items-center justify-between">
                    <!--<a href="/" class="text-white text-3xl font-semibold uppercase hover:text-gray-300">Admin</a>-->
                    <logodark href="/" :width="205" :height="50" logo-class="py-3 lg:mr-20"/>
                    <button @click="isOpen = !isOpen" class="text-white text-3xl focus:outline-none">
                        <span :class="!isOpen ? 'flex': 'hidden'" ><i class="fas fa-bars "></i></span>
                        <span :class="isOpen ? 'flex': 'hidden'" ><i class="fas fa-times"></i></span>
                    </button>
                </div>

                <!-- Dropdown Nav -->
                <nav :class="isOpen ? 'flex': 'hidden'" class="flex flex-col pt-4">
                    <router-link to="/admin/dashboard" class="flex items-center active-nav-link text-white py-2 pl-4 nav-item">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </router-link>
                    <router-link to="/admin/advertisements" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-sticky-note mr-3"></i>
                        Advertisements
                    </router-link>
                    <router-link to="/admin/users" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-table mr-3"></i>
                        Users
                    </router-link>
                    <router-link to="/admin/brands" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-align-left mr-3"></i>
                        Brands
                    </router-link>
                    <router-link to="/admin/categories" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-tablet-alt mr-3"></i>
                        Categories
                    </router-link>
                    <router-link to="/admin/xml-feed-list" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-calendar mr-3"></i>
                        XML Feeds
                    </router-link>
                    <router-link  to="/admin/banner-ads-list" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-cogs mr-3"></i>
                        Banners
                    </router-link>
                    <a href="#" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-user mr-3"></i>
                        My Account
                    </a>
                    <a href="#" @click.prevent="logout" class="flex items-center text-white opacity-75 hover:opacity-100 py-2 pl-4 nav-item">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Sign Out
                    </a>
                </nav>
                <!-- <button class="w-full bg-white cta-btn font-semibold py-2 mt-5 rounded-br-lg rounded-bl-lg rounded-tr-lg shadow-lg hover:shadow-xl hover:bg-gray-300 flex items-center justify-center">
                    <i class="fas fa-plus mr-3"></i> New Report
                </button> -->
            </header>

            <div class="w-full overflow-x-hidden border-t flex flex-col">
                <main class="w-full flex-grow p-6 mb-10">
                    <h1 class="text-3xl text-black pb-6">{{currentRoute.breadCrumb}}</h1>
                    <hr class="mb-6"/>

                   <router-view/>
                </main>

               <footer-layout/>
            </div>

        </div>

    </div>

</template>

<script>
    import Logo from "../../components/Logo";
    import {mapGetters} from 'vuex'
    import FooterLayout from "../../components/Footer/FooterLayout";
    import ClickOutside from 'vue-click-outside'
    import Logodark from "../../components/Logodark";

    export default {
        name: "AdminIndex",
        layout: 'admin',
        middleware: "admin",
        components: {
            Logodark,
            FooterLayout,
            Logo,
        },
        directives: {
            ClickOutside,
        },
        data() {
            return {
                isOpen:false,
                toggleOpen:false,
                routeName: null
            }
        },

        beforeRouteEnter(to, from, next){
            next((vm) => vm.loadData(to));
        },
        beforeRouteUpdate(to, from, next){
            this.loadData(to);
            next();
        },
        methods: {
            loadData(route){
                this.routeName = route.name;
                this.isOpen = false;
                this.$store.dispatch('global/setLoading', false);
            },
            getSidebarTabClass(name){
                if(name === this.routeName){
                    return 'active-nav-link'
                }else{
                    return 'opacity-75'
                }
            },
            closeToggle(){
                this.toggleOpen = false
            },
            newAdvertisement(){
                this.$router.push({name:'admin.advertisement.add'});
            },
            async logout() {
                await
                    this.$store.dispatch('auth/logout');
                // Redirect to login.
                await
                    this.$router.push({name: 'admin.login'});
            }

        },
        computed: {
            currentRoute() {
                return this.$store.state.global.currentRoute;
            },
            ...mapGetters({
                user: 'auth/user'
            }),
        }
    }
    ;
</script>

<style scoped>
    .bg-sidebar { background: #3d68ff; }
    .cta-btn { color: #3d68ff; }
    .upgrade-btn { background: #1947ee; }
    .upgrade-btn:hover { background: #0038fd; }
    .active-nav-link { background: #1947ee; }
    .nav-item:hover { background: #1947ee; }
    .account-link:hover { background: #3d68ff; }
</style>