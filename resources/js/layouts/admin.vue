<template>
    <div class="flex flex-col">
        <upper-nav-bar/>
        <div class="w-full h-screen body-container" id="main-body">
            <child/>
            <!--<footer-layout/>-->
        </div>
    </div>

</template>

<script>

    import FooterLayout from "../components/Footer/FooterLayout.vue";
    import Logo from "../components/Logo";
    import Navbar from "../components/Navbar";
    import UpperNavBar from "../pages/admin/components/UpperNavBar";


    export default {
        name: 'adminLayout',
        components: {
            UpperNavBar,
            Navbar,
            Logo,
            FooterLayout
        },
    }
</script>
