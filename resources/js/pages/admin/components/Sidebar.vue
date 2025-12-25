<template>
    <!-- give the sidebar z-50 class so its higher than the navbar if you want to see the logo -->
    <!-- you will need to add a little "X" button next to the logo in order to close it though -->
    <div class="w-1/2 md:w-1/3 lg:w-64 fixed md:top-6 mt-2 md:left-0 h-screen lg:block bg-gray-100 border-r z-30" :class="sideBarOpen ? '' : 'hidden'" id="main-nav">

        <div class="w-full h-20 border-b flex px-4 items-center mb-8">
            <!--<p class="font-semibold text-3xl text-blue-400 pl-4">LOGO</p>-->
            <!--<button @click="toggleSidebar">X</button>-->
            <logo width="170"/>
        </div>

        <div class="mb-4 px-4">
            <router-link  to="/admin/dashboard"
                          @click.native="toggleSidebar"
                          class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                          :class="[{'bg-gray-200' : currentRoute.children[0] === 'Dashboard'}, '']"
            >
                <i class="fas fa-home"></i>
                <span class="text-gray-700 ml-4">Dashboard</span>
            </router-link>
        </div>
        <div class="mb-4 px-4">
            <p class="pl-4 text-sm font-semibold mb-1">MAIN</p>

            <router-link to="/admin/users"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'Users'}, '']"
            >
                <i class="fas fa-user-friends"></i>
                <span class="text-gray-700 ml-4">Users</span>
            </router-link>

            <router-link to="/admin/salesrepresentatives"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'Sales Representatives'}, '']"
            >
                <i class="fas fa-user-friends"></i>
                <span class="text-gray-700 ml-4">Sales Representatives</span>
            </router-link>

            <router-link to="/admin/brands"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'Brands'}, '']"
            >
                <i class="fas fa-warehouse"></i>
                <span class="text-gray-700 ml-4">Brands</span>
            </router-link>

            <router-link to="/admin/categories"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'Categories'}, '']"
            >
                <i class="fas fa-truck"></i>
                <span class="text-gray-700 ml-4">Categories</span>
            </router-link>

        </div>

        <div class="mb-4 px-4">
            <p class="pl-4 text-sm font-semibold mb-1">ADVERTISEMENTS</p>

            <router-link to="/admin/advertisement"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'Add'},'']"
            >
                <i class="fas fa-plus-circle"></i>
                <span class="text-gray-700 ml-4">Add</span>
            </router-link>

            <router-link to="/admin/advertisements"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'List'}, '']"
            >
                <i class="fas fa-list-ol"></i>
                <span class="text-gray-700 ml-4">List</span>
            </router-link>
        </div>

        <div class="mb-4 px-4">
            <p class="pl-4 text-sm font-semibold mb-1">MISC</p>

            <router-link to="/admin/xml-feed-list"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'XML Feeds'}, '']"
            >
                <i class="fas fa-file-alt"></i>
                <span class="text-gray-700 ml-4">XML Feeds</span>
            </router-link>

            <router-link to="/admin/banner-ads-list"
                         @click.native="toggleSidebar"
                         class="w-full flex items-center text-blue-400 h-10 pl-4 hover:bg-gray-200 rounded-lg cursor-pointer"
                         :class="[{'bg-gray-200' : currentRoute.children[0] === 'Banners'}, '']"
            >
                <i class="fas fa-file-image"></i>
                <span class="text-gray-700 ml-4">Banners</span>
            </router-link>
        </div>

    </div>
</template>

<script>
    import { mapGetters } from 'vuex'
    import Logo from "../../../components/Logo";
    export default {
        name: 'Sidebar',
        components: {Logo},
        beforeRouteEnter(to, from, next){
            next((vm) => vm.loadData(to.meta.breadCrumb.children[0]));
        },
        beforeRouteUpdate(to, from, next){
            this.loadData(to.meta.breadCrumb.children[0]);
            next();
        },
        data() {
            return {
                routeName: null
            }
        },
        methods: {
            loadData(route) {
                console.log(route);
                this.routeName = route;
                this.$store.dispatch('global/setLoading', false);
            },
            toggleSidebar() {
                if(this.sideBarOpen){
                    this.$store.dispatch('global/toggleSidebar')
                }
            },
            getSidebarTabClass(name) {
                if (name === this.routeName) {
                    return 'bg-gray-200'
                } else {
                    return ''
                }
            },
        },
        computed: {
            currentRoute() {
                return this.$store.state.global.currentRoute.breadCrumb;
            },
            ...mapGetters({
                sideBarOpen: 'global/sideBarOpen'
            })
        },

    }
</script>