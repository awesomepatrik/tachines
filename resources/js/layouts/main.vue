<template>
    <div class="h-screen flex flex-col w-full bg-gray-100" >
        <navbar/>

        <container>
            <child/>
        </container>

        <footer-layout/>
    </div>
</template>

<script>

    import Navbar from "../components/Navbar.vue";
    import Container from "../components/Container.vue";
    import FooterLayout from "../components/Footer/FooterLayout.vue";

    export default {
        name: 'mainLayout',
        components: {
            FooterLayout,
            Container,
            Navbar
        },
        mounted () {
            this.$cookiebot.consentBanner()
        }
    }
</script>
