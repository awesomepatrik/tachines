<template>
    <div :class="wrapper" v-click-outside="hideProfile">

        <button-blue-light :handle-click="dropDownOpen" extra-css="flex items-center focus:outline-none overflow-hidden w-full button-container">
            <profile-drop-down-pic/>
        </button-blue-light>

        <div v-show="openDropDown"
             class="transition duration-300 ease-in-out absolute top-full p-2 shadow bg-white right-0 w-64 rounded z-20">
            <ul class="flex flex-col ">
                <li class="border-b-2 border-black-600 ">
                    <div class="flex items-center w-full py-3">
                        <div class="flex items-center focus:outline-none overflow-hidden w-12 h-12">
                            <template v-if="user.photo_url.includes('gravatar')">
                                <profile-drop-down-pic-dark/>
                            </template>
                            <template v-else>
                                <img class="block object-contain" :src="user.photo_url"/>
                            </template>
                        </div>


                        <a @click.prevent=""
                           class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none cursor-pointer">
                            <span class="text-xl font-semibold capitalize text-black">{{ user.name }}</span>
                        </a>
                    </div>

                </li>
                <li v-for="(option, key) in options" :key="key">
                    <a @click.prevent="navigateRoute(option)"
                       class="flex items-center w-full transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none cursor-pointer">

                        <template v-if="option.name === 'My Profile'">
                            <profile-drop-down-pic-dark :width="20" :height="20"/>
                            <span class="text-sm font-semibold text-black ml-3">{{ option.text_translation !== undefined ? $t(option.text_translation): option.name }}</span>
                        </template>

                        <template v-else-if="option.name === 'Dashboard'">
                            <home :width="20" :height="20"/>
                            <span class="text-sm font-semibold text-black ml-3">{{ option.text_translation !== undefined ? $t(option.text_translation): option.name }}</span>
                        </template>

                        <template v-else-if="option.name === 'Logout'">
                            <power :width="20" :height="20"/>
                            <span class="text-sm font-semibold text-black ml-3">{{ option.text_translation !== undefined ? $t(option.text_translation): option.name }}</span>
                        </template>

                        <template v-else>
                            <span class="text-sm font-semibold text-black">{{ option.text_translation !== undefined ? $t(option.text_translation): option.name }}</span>
                        </template>

                    </a>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
    import {mapGetters} from 'vuex';
    import ClickOutside from 'vue-click-outside'
    import Profile from "../pages/settings/profile";
    import ProfileDropDownPic from "./Svg/ProfileDropDownPic";
    import ProfileDropDownPicDark from "./Svg/ProfileDropDownPicDark";
    import Home from "./Svg/Home";
    import Power from "./Svg/Power";
    import ButtonBlueLight from "./Button/ButtonBlueLight";

    export default {
        name: "ProfileDropDown",
        components: {ButtonBlueLight, Power, Home, ProfileDropDownPicDark, ProfileDropDownPic, Profile},
        props: {
            size: {
                type: String,
                default: ''
            },
            extraCss: {
                type: String,
                default: ''
            }
        },
        data() {
            return {
                openDropDown: false,
                options: [
                    {
                        routeName: 'settings.profile',
                        name: "My Profile",
                        text_translation:"my_profile",
                        image_url: ''
                    },
                    {
                        routeName: 'dashboard.index',
                        name: 'Dashboard',
                        image_url: ''
                    },
                    {
                        routeName: 'login',
                        name: "Logout",
                        text_translation:"user_logout",
                        image_url: ''
                    },
                ],
            }
        },
        directives: {
            ClickOutside,
        },

        methods: {
            hideProfile() {
                this.openDropDown = false
            },
            dropDownOpen(){
                if(this.openDropDown)
                    this.openDropDown = false;
                else
                    this.openDropDown = true;
            },
            async navigateRoute(option) {
                switch (option.name) {
                    case 'Logout':
                        // Log out the user.
                        await this.$store.dispatch('auth/logout');
                        // Redirect to login.
                        await this.$router.push({name: 'login'});
                        break;

                    case 'Dashboard':
                        let dashboardRoute = '';
                        if (this.user.user_type.id === 1 || this.user.user_type.type === "Buyer") {
                            dashboardRoute = 'dashboard.index';

                        } else if (this.user.user_type.id === 2 || this.user.user_type.type === "Dealer") {
                            dashboardRoute = 'dashboard.index';

                        } else if (this.user.user_type.id === 3 || this.user.user_type.type === "Admin") {
                            dashboardRoute = 'admin.dashboard';
                        }
                        await this.$router.push({name: dashboardRoute});
                        break;

                    default:
                        await this.$router.push({name: option.routeName});
                        break;
                }

                this.openDropDown = false;
            },
        },
        computed: {
            ...mapGetters({
                user: 'auth/user',
            }),
            avatar() {
                return [
                    'flex items-center focus:outline-none overflow-hidden w-full h-full',
                ]
            },
            wrapper() {
                return [
                    this.extraCss,
                    'items-center justify-center lg:flex'
                ]
            }
        }
    }
</script>

<style lang="scss">
    .button-container {
        @apply p-[0.98rem]
        }
</style>
