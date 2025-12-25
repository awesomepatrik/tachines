<template>
    <div class="sticky fixed mt-3 z-40 nav-container">
        <div class="w-full h-20 px-6 bg-gray-100 border-b flex items-center justify-between">

            <!-- left navbar -->
            <div class="flex">

                <!-- mobile hamburger -->
                <div class="inline-block lg:hidden flex items-center mr-4">
                    <button class="hover:text-blue-500 hover:border-white focus:outline-none navbar-burger" @click="toggleSidebar()">
                        <svg class="h-5 w-5" v-bind:style="{ fill: 'black' }" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><title>Menu</title><path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"/></svg>
                    </button>
                </div>

                <!-- search bar -->
                <div class="relative text-gray-600">
                    <input type="search" name="serch" placeholder="Search advertisements..." class="bg-white h-10 w-full xl:w-64 px-5 rounded-lg border text-sm focus:outline-none">
                    <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 56.966 56.966" style="enable-background:new 0 0 56.966 56.966;" xml:space="preserve" width="512px" height="512px">
                      <path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"/>
                    </svg>
                    </button>
                </div>
            </div>


            <!-- right navbar -->
            <div class="flex items-center relative">
                <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 0 24 24" width="24" class="fill-current mr-3 hover:text-blue-500"><path d="M0 0h24v24H0z" fill="none"/><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/></svg>
                <img :src="user.photo_url" class="w-12 h-12 rounded-full shadow-lg" @click="dropDownOpen = !dropDownOpen">
            </div>
        </div>

        <template v-if="!sideBarOpen">
            <div class="shadow-lg w-full flex p-6 bg-gray-100 items-center">
                <!-- breadcrumb -->
                <nav class="text-sm font-semibold items-center" aria-label="Breadcrumb">
                    <ol class="list-none p-0 inline-flex">
                        <li class="flex items-center text-blue-500">
                            <a href="#" class="text-gray-700">{{currentRoute.name}}</a>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="fill-current w-3 h-3 mx-3"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
                        </li>
                        <li v-for="(item,index) in currentRoute.children" class="flex items-center text-blue-500">
                            <a href="#" class="text-gray-700">{{item}}</a>

                            <template v-if="index !== currentRoute.children.length -1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="fill-current w-3 h-3 mx-3"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
                            </template>
                        </li>
                    </ol>
                </nav>
                <!-- breadcrumb end -->
            </div>
        </template>


        <!-- dropdown menu -->
        <div class="absolute bg-gray-100 border border-t-0 shadow-xl text-gray-700 rounded-b-lg w-48 bottom-10 right-0 mr-6" :class="dropDownOpen ? '' : 'hidden'">
            <a href="#" class="block px-4 py-2 hover:bg-gray-200">Account</a>
            <a href="#" class="block px-4 py-2 hover:bg-gray-200">Settings</a>
            <a href="#" @click.prevent="logout" class="block px-4 py-2 hover:bg-gray-200">Logout</a>
        </div>
        <!-- dropdown menu end -->

    </div>
</template>

<script>
    import { mapGetters} from 'vuex'
    export default {
        name: 'Navbar',
        data() {
            return {
                dropDownOpen: false
            }
        },
        methods: {
            toggleSidebar() {
                this.$store.dispatch('global/toggleSidebar')
            },
            async logout() {
                await
                    this.$store.dispatch('auth/logout');
                // Redirect to login.
                await
                    this.$router.push({name: 'admin.login'});
            }
        },
        computed:{
            currentRoute() {
                return this.$store.state.global.currentRoute.breadCrumb;
            },
            ...mapGetters({
                user: 'auth/user',
                sideBarOpen: 'global/sideBarOpen'
            })
        }
    }
</script>

<style lang="scss">
    .nav-container{
        @apply top-[2rem]
    }
</style>