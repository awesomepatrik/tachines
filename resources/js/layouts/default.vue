<template>
    <div class="main-layout">
        <navbar_old />

        <div class="container mt-4">
            <child />
        </div>
    </div>
</template>

<script>
    import Navbar_old from "../components/Navbar_old.vue";

    export default {
        name: 'MainLayout',

        components: {
            Navbar_old
        }
    }
</script>
