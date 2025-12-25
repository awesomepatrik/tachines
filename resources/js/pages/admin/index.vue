<template>
    <div class="leading-normal tracking-normal" id="main-body">
        <div class="flex flex-wrap">
            <Sidebar/>
            <div class="w-full bg-gray-100 pl-0 lg:pl-64 min-h-screen" :class="sideBarOpen ? 'overlay' : ''" id="main-content">

                <navbar/>

                <div class="flex flex-col p-6 bg-gray-100 m-10">
                    <transition name="page" mode="out-in">
                        <router-view />
                    </transition>
                </div>

                <footer-layout/>
            </div>
        </div>
    </div>
</template>

<script>
    import Sidebar from "./components/Sidebar";
    import Navbar from "./components/NavBar";
    import FooterLayout from "../../components/Footer/FooterLayout";
    import { mapGetters} from 'vuex'
    import ChevronRight from "../../components/Svg/ChevronRight";
    import LocaleDropDown from "../../components/LocaleDropdown"
    export default {
        name: "AdminIndex",
        middleware:'admin',
        layout: 'admin',
        components: {ChevronRight, FooterLayout, Navbar, Sidebar, LocaleDropDown},
        computed:{
            ...mapGetters({
                sideBarOpen: 'global/sideBarOpen'
            })
        },
    }
</script>

<style scoped>

</style>