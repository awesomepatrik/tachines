import * as types from '../mutation-types'

// state
export const state = {
    isLoading:false,
    currentRoute:null,
    setAdminWrapper:true,
    password: '',
    sideBarOpen:false,
    currentCategory:null,
    currentCategoryDealer:null,
    currentCurrency:'DKK',
}

// getters
export const getters = {
    isLoading: state => state.isLoading,
    currentRoute:state => state.currentRoute,
    password:state => state.password,
    sideBarOpen:state => state.sideBarOpen,
    currentCategory:state => state.currentCategory,
    currentCategoryDealer:state => state.currentCategoryDealer,
    currentCurrency:state => state.currentCurrency,
}

// mutations
export const mutations = {
    [types.SET_LOAD](state, load) {
        state.isLoading = load
    },
    [types.SET_ROUTE](state, route) {
        state.currentRoute = route
    },
    [types.SET_ADMIN_WRAPPER](state, wrapper) {
        state.setAdminWrapper = wrapper
    },
    [types.SET_PASSWORD](state, password) {
        state.password = password
    },
    [types.SET_ADMIN_SIDEBAR](state) {
        state.sideBarOpen = !state.sideBarOpen
    },
    [types.SET_CURRENT_CATEGORY](state, category) {
        state.currentCategory = category
    },
    [types.SET_CURRENT_CATEGORY_DEALER](state, category) {
        state.currentCategoryDealer = category
    },
    [types.SET_CURRENT_CURRENCY](state, currency) {
        state.currentCurrency = currency
    },
}

// actions
export const actions = {
    setLoading({commit}, load) {
        commit(types.SET_LOAD, load);
    },
    setRoute({commit}, route) {
        commit(types.SET_ROUTE, route);
    },
    setAdminWrapper({commit}, wrapper) {
        commit(types.SET_ADMIN_WRAPPER, wrapper);
    },
    setPassword({commit}, password) {
        commit(types.SET_PASSWORD, password);
    },
    toggleSidebar({commit}) {
        commit(types.SET_ADMIN_SIDEBAR);
    },
    setCurrentCategory({commit}, category){
        commit(types.SET_CURRENT_CATEGORY, category)
    },
    setCurrentCategoryDealer({commit}, category){
        commit(types.SET_CURRENT_CATEGORY_DEALER, category)
    },
    setCurrentCurrency({commit}, currency){
        commit(types.SET_CURRENT_CURRENCY, currency)
    }
}

