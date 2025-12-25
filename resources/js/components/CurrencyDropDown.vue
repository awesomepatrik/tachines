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

    <div class="language ml-3 relative" v-if="currencies.length > 0" v-click-outside="hide">
        <button @click="open = !open" class="flex items-center focus:outline-none p-2">
            <img class="rounded-full w-4 block mr-2"
                 :src="`https://hatscripts.github.io/circle-flags/flags/${selectedCountry}.svg`">
            <span class="text-xs">{{ selected }}</span>
        </button>
        <div v-show="open"
             class="transition duration-300 ease-in-out absolute top-full p-2 shadow bg-white right-0 w-64 rounded z-20">
            <label class="text-xs font-semibold p-2">Currency</label>
            <ul>
                <li v-for="item in currencies">
                    <template v-if="item.country_code">
                        <button @click.prevent="setCurrency(item)"
                                class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                            <img class="rounded-full w-4 block mr-2"
                                 :src="`https://hatscripts.github.io/circle-flags/flags/${item.country_code.toLowerCase()}.svg`">
                            <span class="text-xs text-gray-700">{{ item.value }}</span>
                        </button>
                    </template>

                </li>
            </ul>
        </div>
    </div>
</template>

<script>
    import {loadMessages} from '~/plugins/i18n'
    import ClickOutside from 'vue-click-outside'

    export default {
        name: 'CurrencyDropDown',
        data() {
            return {
                open: false,
                selected: 'DKK',
                currencies: [],
                selectedCountry: 'dk'
            }
        },
        directives: {
            ClickOutside,
        },
        async mounted() {
            await this.getCurrencies();
        },
        methods: {
            async setCurrency(item) {
                this.selected = item.value;
                this.selectedCountry = item.country_code.toLowerCase();
                await this.$store.dispatch('global/setCurrentCurrency', item.value);
                this.open = false;
            },
            hide() {
                this.open = false;
            },
            async getCurrencies() {
                await axios.post('/api/currencies').then(response => {
                    if (response.data.success) {
                        this.currencies = response.data.result;
                    }
                })
            },
            getCode(item) {
                if (item.country) {
                    return
                } else
                    return ''
            }
        }
    }
</script>
