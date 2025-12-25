<template>
    <section :class="'section ' + (this.openNav ? 'openNav' : '')">
        <div class="px-4 mb-8 flex items-center">
            <div @click="toggleNav" class="burger-nav  mt-3 lg:mt-5">
                <div></div>
                <div></div>
                <div></div>
            </div>
            <!-- <div :class="'burger-nav-bg ' + (this.openNav ? 'show' : '')"></div> -->
            <Logo
                    href="/"
                    :width="205"
                    :height="35"
                    logo-class="py-3 lg:mr-20 mt-3 lg:mt-5"
            />
        </div>
        <div class="lr-cont">
            <div v-click-outside="() => toggleNav(false)" :class="'left ' + (this.openNav ? 'open' : '' )">
                <div class="p-4 from-blue to-blue-800 bg-gradient-to-b rounded-md min-h-screen">
                    <div class="flex items-center border-b pb-3">
                        <div class="profile-pic">
                            <profile-pic :img="user.photo_url"></profile-pic>
                        </div>
                        <div>
                            <h1 class="font-headline sm">{{ user.name }}</h1>
                            <h2 class="font-headline text-xs text-gray-400 break-all">{{ user.email }}</h2>
                        </div>
                    </div>
                    <ul>
                        <li>
                            <router-link
                                    to="/dashboard/ActiveAds"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_active_ads')}}</span>
                            </router-link>
                        </li>

                        <li>
                            <router-link
                                    to="/dashboard/CreatedAds"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_created_ads')}}</span>
                            </router-link>
                        </li>

                        <li>
                            <router-link
                                    to="/dashboard/YourAdsContactLogs"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_ads_message_logs')}}</span>
                            </router-link>
                        </li>

                        <li>
                            <router-link
                                    to="/dashboard/AdsFavorite"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_favorite_ads')}}</span>
                            </router-link>
                        </li>

                        <li>
                            <router-link
                                    to="/dashboard/AdsContactLogs"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_message_logs')}}</span>
                            </router-link>
                        </li>

                        <li>
                            <router-link
                                    to="/dashboard/SalesReps"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_sale_representative')}}</span>
                            </router-link>
                        </li>

                        <li>
                            <a
                                    href="#"
                                    @click.prevent="logout"
                                    class="flex items-center space-x-3 text-gray-700 p-2 rounded-md font-medium hover:bg-gray-200 focus:bg-gray-200 focus:shadow-outline"
                            >
                <span class="text-gray-600">
                  <svg
                          class="h-5"
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                  >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                    />
                  </svg>
                </span>
                                <span>{{$t('user_logout')}}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="right">
                <div>
                    <div class="flex flex-col px-3 py-10 min-h-screen"
                         :class="[{ 'rounded-lg bg-white': adminWrapper },{ 'bg-gray-100': !adminWrapper },]">

                        <transition name="fade" mode="out-in">

                            <router-view/>
                        </transition>
                    </div>
                </div>
                <!-- <div class="p-4 bg-white rounded-md shadow-sm">213213213</div> -->
            </div>
        </div>
    </section>
</template>

<script>
import Logo from "../../components/Logo";
import { mapGetters } from "vuex";
import FooterLayout from "../../components/Footer/FooterLayout";
import ProfilePic from '../../components/ProfilePic.vue';
import ClickOutside from 'vue-click-outside'

export default {
  name: "DealerIndex",
  layout: "admin",
  middleware: "auth",
  directives: { ClickOutside },
  components: {
    FooterLayout,
    Logo,
    ProfilePic,
  },
  data: () => ({
    openNav: false,
  }),
  methods: {
    async logout() {
      await this.$store.dispatch("auth/logout");
      // Redirect to login.
      await this.$router.push({ name: "login" });
    },
    toggleNav(data = null) {
      if(data === null) {
        this.openNav = this.openNav === true ? false : true
      } else {
        this.openNav = data
      }
    }
  },
  computed: {
    currentRoute() {
      return this.$store.state.global.currentRoute;
    },
    adminWrapper() {
      return this.$store.state.global.setAdminWrapper;
    },
    ...mapGetters({
      user: "auth/user",
    }),
  },
};
</script>

<style lang='scss' scoped>
  .section {
    @apply transition-all duration-200 px-[1.3rem] py-[1.9rem] bg-[#f5f6fa] border-t border-blue border-t-2;
    @media (max-width: theme('screens.md')) {
      &.openNav {
        transform: translateX(14.3rem);
        .burger-nav div:nth-child(1) {
          transform: rotate(45deg) translate(0.4rem, 0.4rem);
        }
        .burger-nav div:nth-child(2) {
          transform: rotate(-45deg);
        }
        .burger-nav div:nth-child(3) {
          @apply hidden
        }
      }
    }
  }
  .burger-nav {
    @apply block md:hidden flex flex-col mr-8 cursor-pointer;
    div {
      @apply h-[0.3rem] w-[1.5rem] bg-black my-[0.15rem] transition-all duration-500;
    }
  }
  @media (max-width: theme('screens.md')) {
    .burger-nav-bg {
      @apply fixed top-0 left-0 w-full h-full bg-black z-40 hidden;
      &.show {
        @apply block;
      }
    }
  }
  .lr-cont {
    @apply md:flex
  }
  .left {
    @apply text-white w-[14.3rem] md:mr-[1rem];
    @media (max-width: theme('screens.md')) {
      @apply transition-all duration-200 z-50;
      position: fixed;
      top: 0;
      left: 0;
        margin-top: 39px;
      transform: translateX(-14.3rem);
      &:not(.open) {

      }
    }
  }
  .left * {
    @apply text-white
  }
  .left li > a {
    padding-bottom: 1rem !important;
    padding-top: 1rem !important;
  }
  .left li {
    @apply relative
  }
  .left li > a.router-link-active::after {
    content: '';
    display: block;
    position: absolute;
    left: -0.75rem;
    height: 0.3rem;
    width: 0.3rem;
    background-color: white;
    border-radius: 100%;
  }
  .left li > a:hover, .left li > a:active, .left li > a:focus {
    background: none !important;
  }
  .left li > a > span:nth-child(2) {
    @apply text-[0.6rem] uppercase
  }
  .left > * {
    @apply sticky top-0
  }
  .right {
    @apply md:ml-[1rem];
    display: grid;
    gap: 1.9rem;
    box-shadow: 0px 0px 9px 9px #00000003;
    @media (min-width: theme('screens.md')) {
      width: calc(100% - 15.3rem);
    }
    @media (max-width: theme('screens.md')) {
      display: block;
    }
  }
  .right > * {
    @apply col-span-full p-4 bg-white rounded-md shadow-sm
  }
  .profile-pic .user-pic {
    @apply w-10 mb-0 mr-3
  }
</style>