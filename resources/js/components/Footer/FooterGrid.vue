<template>
    <div class="footer-grid">
        <div
                class="left"
        >
            <div>
                <h2 class="text-gray-100 font-bold mb-3">{{$t('footer_1')}}</h2>
                <ul>
                    <li class="text-gray-100">
                        <router-link class="fg__link" to="/about"> {{$t('service_1')}} </router-link>
                        <router-link class="fg__link" to="/contact-us"> {{$t('service_2')}} </router-link>
                        <router-link class="fg__link" to="/feedback"> {{$t('service_3')}} </router-link>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="text-gray-100 font-bold mb-3">{{$t('footer_2')}}</h2>
                <ul>
                    <li class="text-gray-100" >
                        <a class="fg__link" href="#"> {{$t('products_1')}}</a>
                        <router-link class="fg__link" to="/advertisement/first-ad-form"> {{$t('products_2')}}</router-link>
                        <router-link class="fg__link" to="/buy-a-banner"> {{$t('products_3')}}</router-link>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="text-gray-100 font-bold mb-3">{{$t('footer_3')}}</h2>
                <ul>
                    <li class="text-gray-100">
                        <router-link class="fg__link" to="/dealers"> {{$t('footer_3_item1')}} </router-link>
                        <a class="fg__link" target="_blank" href="https://dansketransportmedier.dk"> dansketransportmedier.dk </a>
                        <a class="fg__link" target="_blank" href="https://lastbilbasen.dk"> lastbilbasen.dk </a>
                        <a class="fg__link" target="_blank" href="https://lastbilmagasinet.dk"> lastbilmagasinet.dk </a>
                        <a class="fg__link" target="_blank" href="https://transporttidende.com"> transporttidende.com</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="right">
            <logodark logo-class="logo" :width="200" :height="45" :dark="true"/>
            <p class="welcome">
                {{$t('your_always_welcome')}}.
            </p>
                <span class="hello">{{$t('sales_email')}}: <br> <a href="mailto:martin@tachines.com" class="fg__link">martin@tachines.com</a></span>
                <span class="hello">{{$t('technical_support_email')}}: <br> <a href="mailto:rasmus@tachines.com" class="fg__link">rasmus@tachines.com</a></span>
            <div class="social-media">
                <a class="fg__link" target="_blank" href="https://www.facebook.com/Tachines-110272534899387"> <fb :width="35" :height="35" class="mr-10"/></a>
                <!--<insta :width="35" :height="35" class="mr-10"/>-->
                <!--<tweet :width="35" :heigth="35" class="mr-10"/>-->
                <!--<linki :width="35" :height="35"/>-->
            </div>
        </div>
    </div>
</template>

<script>
    import Logodark from "../Logodark.vue";
    import Fb from "../Svg/Fb.vue";
    import Insta from "../Svg/Insta.vue";
    import Linki from "../Svg/Linki.vue";
    import Tweet from "../Svg/Tweet.vue";

    export default {
        components: {Fb, Insta, Tweet, Linki, Logodark},
        data: () => ({
            maxLength: 4
        }),
    };
</script>

<style lang='scss' scoped>
    .footer-grid {
        @apply md:flex md:py-5 md:mx-[6.7rem]
        }

    .left {
        @apply md:w-[67.7%] md:border-r border-[#5a6172] md:pr-4 md:text-left text-center col-span-5 grid md:grid-cols-4 grid-cols-2 gap-4 md:pt-[5.5rem] md:pb-[3.1rem]
        }

    .left h2 {
        @apply font-headline text-[0.95rem]
        }

    .left > div {
        @apply mb-3
        }

    .right {
        @apply md:w-[32%] col-span-2 flex flex-col justify-center md:pl-28
        }

    .hello {
        @apply block text-gray-100 py-2 font-bold md:my-5 my-2 md:text-left text-center
        }

    .welcome {
        @apply text-gray-100 md:text-left text-center
        }

    .logo {
        @apply block p-2
        }

    .social-media {
        @apply flex flex-row
        }

    .fg__link {
        @apply block py-1 text-[0.9rem]
        }

    @media (max-width: theme('screens.md')) {
        .logo {
            @apply mx-auto
            }
        .social-media {
            @apply justify-evenly
            }
        .social-media svg {
            @apply m-0
            }
    }
</style>
