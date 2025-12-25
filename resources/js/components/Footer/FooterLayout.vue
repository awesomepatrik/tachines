<template>
    <footer class="footer">
        <div class="container mx-auto">
            <footer-grid />
            <div class="footer__copyright">
                <p class="footer__copyright_txt">Copyright &copy; {{ new Date().getFullYear() }} | all rights reserved</p>
                <div class="footer__tccp">
                    <a href="#" class="footer__tccp_l mr-10">Terms & conditions</a>
                    <a href="#" class="footer__tccp_l ml-10">Cookie policy</a>
                </div>
            </div>
        </div>
    </footer>
</template>

<script>
    import FooterGrid from './FooterGrid.vue'
    export default {
        components: { FooterGrid }
    }
</script>

<style lang='scss' scoped>
    .footer {
        @apply bg-[#131e35] w-full text-xs md:text-base
    }
    .footer__copyright {
        @apply md:px-[6.7rem] md:mt-0 mt-3 flex md:flex-row flex-col items-center py-4 md:py-10 border-t border-gray-600
    }
    .footer__copyright_txt {
        @apply font-headline md:order-none order-last flex-1 text-gray-100 font-bold md:text-left text-center md:w-auto w-full
    }
    .footer__tccp {
        @apply font-headline md:order-none order-first md:flex items-center justify-around md:w-auto w-full
    }
    .footer__tccp_l {
        @apply font-bold text-gray-100 block
    }
    @media (max-width: theme('screens.md')) {
      .footer__tccp_l {
        @apply mx-0 text-center
      }
      .footer__copyright {
          @apply flex-wrap
      }
      .footer .container {
          @apply max-w-none pt-3
      }
    }
</style>
