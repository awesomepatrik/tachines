<template>
    <!--<li v-if="Object.keys(locales).length > 1" class="nav-item dropdown">-->
        <!--<a class="nav-link dropdown-toggle" href="#" role="button"-->
           <!--data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"-->
        <!--&gt;-->
            <!--{{ locales[locale] }}-->
        <!--</a>-->
        <!--<div class="dropdown-menu">-->
            <!--<a v-for="(value, key) in locales" :key="key" class="dropdown-item" href="#"-->
               <!--@click.prevent="setLocale(key)"-->
            <!--&gt;-->
                <!--{{ value }}-->
            <!--</a>-->
        <!--</div>-->
    <!--</li>-->

    <div class="language ml-3 relative" v-if="Object.keys(locales).length > 0" v-click-outside="hide">
        <button @click="open = !open" class="flex items-center focus:outline-none p-2">
            <img class="rounded-full w-4 block mr-2" :src="`https://hatscripts.github.io/circle-flags/flags/${selected}.svg`">
            <span class="text-xs">{{ locales[locale] }}</span>
        </button>
        <div v-show="open" class="transition duration-300 ease-in-out absolute top-full p-2 shadow bg-white right-0 w-64 rounded z-20">
            <label class="text-xs font-semibold p-2">Language</label>
            <ul>
                <li v-for="(value, key) in locales" :key="key" >
                    <template v-if="key === 'us'">
                        <button @click.prevent="setLocale(key)" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                            <img class="rounded-full w-4 block mr-2" :src="`https://hatscripts.github.io/circle-flags/flags/gb.svg`">
                            <span class="text-xs text-gray-700">{{ value }}</span>
                        </button>
                    </template>

                    <template v-else>
                        <button @click.prevent="setLocale(key)" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                            <img class="rounded-full w-4 block mr-2" :src="`https://hatscripts.github.io/circle-flags/flags/${key}.svg`">
                            <span class="text-xs text-gray-700">{{ value }}</span>
                        </button>
                    </template>

                </li>
                <li>
                    <a href="https://no.tachines.com" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                        <external-link :width="15" :height="15" svg-class="w-4 block mr-2" />
                        <span class="text-xs text-gray-700">NO</span>
                    </a>
                </li>
                <li>
                    <a href="https://sv.tachines.com" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                        <external-link :width="15" :height="15" svg-class="w-4 block mr-2" />
                        <span class="text-xs text-gray-700">SV</span>
                    </a>
                </li>
                <li>
                    <a href="https://fi.tachines.com" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                        <external-link :width="15" :height="15" svg-class="w-4 block mr-2" />
                        <span class="text-xs text-gray-700">FI</span>
                    </a>
                </li>
                <li>
                    <a href="https://pl.tachines.com" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                        <external-link :width="15" :height="15" svg-class="w-4 block mr-2" />
                        <span class="text-xs text-gray-700">PL</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
    import {mapGetters} from 'vuex'
    import {loadMessages} from '~/plugins/i18n'
    import ClickOutside from 'vue-click-outside'
    import ExternalLink from "./Svg/ExternalLink";

    export default {
        components: {ExternalLink},
        data(){
            return {
                open: false,
                selected: 'us'
            }
        },
        computed: mapGetters({
            locale: 'lang/locale',
            locales: 'lang/locales',
        }),
        directives: {
            ClickOutside,
        },
        mounted(){

            this.selected = this.locale === 'us' ? 'gb' : this.locale ;
        },
        methods: {
            setLocale(locale) {
                if (this.$i18n.locale !== locale) {
                    loadMessages(locale)
                    this.$store.dispatch('lang/setLocale', {locale})
                    this.open = false;

                    if(locale === 'us')
                        this.selected = 'gb';
                    else
                        this.selected = locale;
                }
            },
            hide(){
                this.open=false;
            }
        }
    }
</script>
