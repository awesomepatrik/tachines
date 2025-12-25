<template>
  <div class="h-screen flex flex-col w-full bg-gray-100 ">

      <navbar-login/>
      <div class="basic-container">
          <container>
              <child />
          </container>
      </div>


      <footer-layout/>

  </div>
</template>

<script>
import Container from "../components/Container";
import FooterLayout from "../components/Footer/FooterLayout";
import NavbarLogin from "../pages/admin/components/NavbarLogin";
export default {
  name: 'BasicLayout',
    components: {NavbarLogin, FooterLayout, Container}
}
</script>

<style lang="scss">
    .basic-container{
        @apply mt-[1rem]
    }
</style>