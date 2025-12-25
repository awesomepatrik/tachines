import TruckSearch from '../pages/public/TruckSearch'
import Login from '../pages/auth/login'
import Register from '../pages/auth/register'
import RegisterInfo from '../pages/auth/registerStep2'
import Email from '../pages/auth/password/email'
import ResetPassword from '../pages/auth/password/reset'
import Verify from '../pages/auth/verification/verify'
import ResendVerification from '../pages/auth/verification/resend'
import Home from '../pages/home'
import Settings from '../pages/settings/index'
import SettingsProfile from '../pages/settings/profile'
import SettingsPassword from '../pages/settings/password'
import FirstAdForm from '../pages/dealer/FirstAdForm'
import SecondAdForm from '../pages/dealer/SecondAdForm'
import ThirdAdForm from '../pages/dealer/ThirdAdForm'
import FourthAdForm from '../pages/dealer/FourthAdForm'
import AdFormList from '../pages/dealer/AdFormList'
import BoostFormList from '../pages/dealer/BoostFormList'
import FinalAdForm from '../pages/dealer/FinalAdForm'
import Error404 from '../pages/errors/404'
import TruckPage from '../pages/public/TruckPage'
import Dealers from '../pages/public/Dealers'
import DealerCatalog from '../pages/public/DealerCatalog'
import DealerIndex from '../pages/dealer/index'
import CreatedAds from '../pages/dealer/CreatedAds'
import ActiveAds from '../pages/dealer/ActiveAds'
import dealerAdsContactLogs from '../pages/dealer/AdsContactLogs'
import AdsFavorite from '../pages/buyer/AdsFavorite'
import AdsContactLogs from '../pages/buyer/AdsContactLogs'
import AdminLogin from '../pages/admin/login'
import AdminIndex from '../pages/admin/index'
import AdminDashboard from '../pages/admin/dashboard'
import AdminAdvertisement from '../pages/admin/advertisement/advertisements'
import AdminAdvertisementInfo from '../pages/admin/advertisement/info'
import AdminUsers from '../pages/admin/user/list'
import AdminUserInfo from '../pages/admin/user/info'
import AdminBrand from '../pages/admin/brand/list'
import AdminBrandInfo from '../pages/admin/brand/info'
import AdminCategories from '../pages/admin/category/list'
import AdminCategoryInfo from '../pages/admin/category/info'
import APIEngineSetup from '../pages/admin/xml/apiEngineXmlFeedList'
import XmlFeedDetails from '../pages/admin/xml/apiEngineXmlFeedDetails'
import XmlFeedSetup from '../pages/admin/xml/apiEngineSetup'
import BannerAdsList from '../pages/admin/banner/bannerAdsList'
import BannerAdsDetails from '../pages/admin/banner/bannerAdsDetails'
import BannerAdsInfo from '../pages/admin/banner/bannerAdsInfo'
import TestingPage from '../pages/TestingPage'
import SalesReps from '../pages/dealer/salesrep/list'
import SalesRepInfo from '../pages/dealer/salesrep/info'
import SalesRepAdmin from '../pages/admin/salesrep/list'
import SalesRepAdminInfo from '../pages/admin/salesrep/info'
import About from '../pages/public/About'
import Banner from '../pages/public/Banner'
import Contact from '../pages/public/Contact'
import FeedBack from '../pages/public/FeedBack'

export default [
    { path: '', name: 'welcome', component: TruckSearch},
    { path: '/vehicle/catalog', redirect: { name: 'welcome' }  },
    { path: '/vehicle/catalog', name: 'home', component: TruckSearch,
        query:{
            search:'',
            category: '',
            category2:'',
            category3:'',
            brand:'',
            country:'',
            structure: '',
            ad_type: '',
            currency: '',
            year_from: '',
            year_to: '',
            mileage_from: '',
            mileage_to: '',
            price_from: '',
            price_to: '',
            category_id:''

        }
    },
    { path: '/vehicle/catalog/:maincategory', name: 'category', component: TruckSearch },

    { path: '/vehicle/catalog/:dealer/:maincategory/:category/:slug', name: 'details', component: TruckPage },
    { path: '/dealers', name: 'dealers', component: Dealers },
    { path: '/about', name: 'about', component: About},
    { path: '/contact-us', name: 'contact', component: Contact},
    { path: '/feedback', name: 'feedback', component: FeedBack},
    { path: '/buy-a-banner', name: 'buyBanner', component: Banner},

    { path: '/vehicle/catalog/dealers/:slug', name: 'dealerCatalog', component: DealerCatalog,
        query:{
            search:'',
            category: '',
            category2:'',
            category3:'',
            brand: '',
            country: '',
            structure: '',
            ad_type: '',
            currency: '',
            year_from: '',
            year_to: '',
            mileage_from: '',
            mileage_to: '',
            price_from: '',
            price_to: '',
            category_id:''
        }
    },
    { path: '/vehicle/catalog/:maincategory/:slug', name: 'dealerCatalogByCategory', component: DealerCatalog},
    { path: '/login', name: 'login', component: Login },
    { path: '/register', name: 'register', component: Register },
    { path: '/register-info', name: 'registerInfo', component: RegisterInfo },
    { path: '/password/reset', name: 'password.request', component: Email },
    { path: '/password/reset/:token', name: 'password.reset', component: ResetPassword },
    { path: '/email/verify/:id', name: 'verification.verify', component: Verify },
    { path: '/email/resend', name: 'verification.resend', component: ResendVerification },

    {
        path: '/dashboard',
        component: DealerIndex,
        children: [
            { path: '/', redirect: { name: 'dashboard.index' } },
            { path: 'ActiveAds', name: 'dashboard.index', component: ActiveAds, meta: { breadCrumb: 'Active Ads' } },
            { path: 'CreatedAds', name: 'dealer.CreatedAds', component: CreatedAds, meta: { breadCrumb: 'Created Ads' } },
            { path: 'YourAdsContactLogs', name: 'dealer.AdsContactLogs', component: dealerAdsContactLogs, meta: { breadCrumb: 'Your Ads Message Logs' } },
            { path: 'AdsFavorite', name: 'buyer.AdsFavorite', component: AdsFavorite, meta: { breadCrumb: 'Favorite Ads' } },
            { path: 'AdsContactLogs', name: 'buyer.AdsContactLogs', component: AdsContactLogs, meta: { breadCrumb: 'Ads Message Logs' } },
            { path: 'SalesReps', name: 'buyer.salesreps', component: SalesReps, meta: { breadCrumb: "Sales Representatives" } },
            { path: 'SalesRep', name: 'buyer.salesrep.add', component: SalesRepInfo, meta: { breadCrumb: "Create Sales Representative" } },
            { path: 'SalesRep/:id', name: 'buyer.salesrep.edit', component: SalesRepInfo, meta: { breadCrumb: "Edit Sales Representative" } },
        ]
    },

    { path: '/advertisement/first-ad-form', name: 'dealer.firstAdForm', component: FirstAdForm },
    { path: '/advertisement/second-ad-form', name: 'dealer.secondAdForm', component: SecondAdForm },
    { path: '/advertisement/third-ad-form', name: 'dealer.thirdAdForm', component: ThirdAdForm },
    { path: '/advertisement/dealer/fourth-ad-form', name: 'dealer.fourthAdForm', component: FourthAdForm },
    { path: '/advertisement/ad-form-list', name: 'dealer.adFormList', component: AdFormList },
    { path: '/advertisement/boost-form-list', name: 'dealer.boostFormList', component: BoostFormList },
    { path: '/advertisement/publish-ad-form', name: 'dealer.publishAdForm', component: FinalAdForm },

    { path: '/admin/login', name: 'admin.login', component: AdminLogin },
    {
        path: '/admin',
        component: AdminIndex,
        children: [
            { path: '/', redirect: { name: 'admin.dashboard' } },
            {
                path: 'dashboard', name: 'admin.dashboard', component: AdminDashboard,
                meta: {
                    breadCrumb: {
                        name: 'Home',
                        children: [
                            'Dashboard'
                        ]
                    }
                }
            },

            {
                path: 'advertisements',
                name: 'admin.advertisements',
                component: AdminAdvertisement,
                meta: {
                    breadCrumb: {
                        name :'Advertisements',
                        children: [
                            'List'
                        ]
                    }
                }
            },
            {
                path: 'advertisement',
                name: 'admin.advertisement.add',
                component: AdminAdvertisementInfo,
                meta: {
                    breadCrumb: {
                        name :'Advertisements',
                        children: [
                            'Add'
                        ]
                    }
                }

            },
            {
                path: 'advertisement/:slug',
                name: 'admin.advertisement.edit',
                component: AdminAdvertisementInfo,
                meta: {
                    breadCrumb: {
                        name :'Advertisements',
                        children: [
                            'List',
                            'Edit'
                        ]
                    }
                }
            },

            {
                path: 'users',
                name: 'admin.users',
                component: AdminUsers,
                meta: {
                    breadCrumb:{
                        name: 'Main',
                        children:[
                            'Users'
                        ]
                    }
                }
            },
            {
                path: 'user/:slug', name: 'admin.user.edit', component: AdminUserInfo,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Users',
                            'Edit'
                        ]
                    }
                }
            },
            {
                path: 'salesrepresentatives', name: 'admin.salesrepresentative', component: SalesRepAdmin,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Sales Representatives',
                        ]
                    }
                }
            },
            {
                path: 'salesrepresentative', name: 'admin.salesrepresentative.add', component: SalesRepAdminInfo,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Sales Representatives',
                            'New'
                        ]
                    }
                }
            },
            {
                path: 'salesrepresentatives/:id', name: 'admin.salesrepresentative.edit', component: SalesRepAdminInfo,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Sales Representatives',
                            'Edit'
                        ]
                    }
                }
            },
            {
                path: 'brands', name: 'admin.brands', component: AdminBrand,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Brands'
                        ]
                    }
                }
            },
            {
                path: 'brand', name: 'admin.brand.add', component: AdminBrandInfo,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Brands',
                            'New Entry'
                        ]
                    }
                }
            },
            {
                path: 'brand/:id', name: 'admin.brand.edit', component: AdminBrandInfo,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Brands',
                            'Edit'
                        ]
                    }
                }
            },

            {
                path: 'categories', name: 'admin.categories', component: AdminCategories,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Categories',
                        ]
                    }
                }
            },
            {
                path: 'categories/:id', name: 'admin.categories.subcategories', component: AdminCategories,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'SubCategories',
                        ]
                    }
                }
            },
            {
                path: 'category', name: 'admin.category.add', component: AdminCategoryInfo,
                meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'New Category',
                        ]
                    }
                }
            },
            {
                path: 'category/:id', name: 'admin.category.edit', component: AdminCategoryInfo, meta: {
                    breadCrumb: {
                        name: 'Main',
                        children: [
                            'Edit',
                        ]
                    }
                }
            },

            {
                path: 'xml-feed-list', name: 'admin.xmlFeedList', component: APIEngineSetup,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'XML Feeds',
                        ]
                    }
                }
            },
            {
                path: 'xml-feed-details/:userId', name: 'admin.xmlFeedDetails', component: XmlFeedDetails,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'XML Feeds',
                            'XML Feed Details'
                        ]
                    }
                }
            },
            {
                path: 'xml-feed-setup/:userId', name: 'admin.xmlFeedSetup', component: XmlFeedSetup,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'XML Feeds',
                            'XML Feed Details',
                            'New XML Feed Setup'
                        ]
                    }
                }
            },
            {
                path: 'xml-feed-setup/:userId/:xmlId', name: 'admin.xmlFeedSetupEdit', component: XmlFeedSetup,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'XML Feeds',
                            'XML Feed Details',
                            'Edit XML Feed Details'
                        ]
                    }
                }
            },

            {
                path: 'banner-ads-list', name: 'admin.bannerAdsList', component: BannerAdsList,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'Banners',
                        ]
                    }
                }
            },
            {
                path: 'banner-ads-info', name: 'admin.bannerAds.add', component: BannerAdsInfo,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'Banners',
                            'New Banner'
                        ]
                    }
                }
            },
            {
                path: 'banner-ads-info/:id', name: 'admin.bannerAds.edit', component: BannerAdsInfo,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'Banners',
                            'Edit Banner'
                        ]
                    }
                }
            },
            {
                path: 'banner-ads-info/:userId/:id', name: 'admin.bannerAdsInfoEdit', component: BannerAdsInfo,
                meta: {
                    breadCrumb: {
                        name: 'Misc',
                        children: [
                            'Banners',
                            'Edit'
                        ]
                    }
                }
            },
        ]
    },

    { path: '/home', name: 'home', component: Home },
    { path: '/contact', name: 'contact', component: Contact },
    {
        path: '/settings',
        component: Settings,
        children: [
            { path: '', redirect: { name: 'settings.profile' } },
            { path: 'profile', name: 'settings.profile', component: SettingsProfile },
            { path: 'password', name: 'settings.password', component: SettingsPassword }
        ]
    },

    { path: '/test', name: 'test', component: TestingPage },
    { path: '*', component: Error404 }
]