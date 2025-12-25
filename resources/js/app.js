import Vue from 'vue'
import store from '~/store'
import router from '~/router'
import i18n from '~/plugins/i18n'
import App from '~/components/App'
import axios from '~/plugins/axios'
import VueToast from 'vue-toast-notification';
import '~/plugins'
import '~/components'

import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import 'vue-toast-notification/dist/theme-sugar.css'
require('vue-image-lightbox/dist/vue-image-lightbox.min.css')
import VueLazyLoad from 'vue-lazyload'
import Hotjar from 'vue-hotjar'
import VueCookieBot from '@ambitiondev/vue-cookiebot-plugin'
// import VueGtag from "vue-gtag";
import VueAnalytics from 'vue-analytics';
import AsyncComputed from 'vue-async-computed'

Vue.component('loading-overlay', Loading)
Vue.use(Loading);
Vue.use(VueToast);
Vue.use(VueLazyLoad);
Vue.use(AsyncComputed)
Vue.use(VueCookieBot, {
    cookieBotID: process.env.MIX_COOKIE_BOT_ID
})

Vue.use(Hotjar, {
    id: process.env.MIX_HOTJAR_SITE_ID // Hotjar Site ID
    ,isProduction: process.env.MIX_HOTJAR_IS_PRODUCTION !== 'false' ? true : false
})
// Vue.use(VueGtag, {
//     config: {
//       id: process.env.MIX_GOOGLETAG_ID,
//       params: {
//         send_page_view: false
//       }
//     }
// });
Vue.use(VueAnalytics, {
    id: process.env.MIX_GOOGLEANALYTICS_ID,
    router
});


window.axios = axios;
window.Vapor = require('laravel-vapor');
Vue.config.productionTip = false;

/* eslint-disable no-new */
const root = new Vue({
    i18n,
    store,
    router,
    ...App
})