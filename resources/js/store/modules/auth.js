import axios from 'axios'
import Cookies from 'js-cookie'
import * as types from '../mutation-types'


// state
export const state = {
    registerUser:{
        lastName: '',
        firstName: '',
        email: '',
        companyName:'',
        password: '',
        password_confirmation: '',
        phone_code:'+45',
        phone: '',
        address: '',
        country_id: 1,
        type: 1,
        website: '',
        photo: '',
        device_name: ''
    },
    user: null,
    token: Cookies.get('token')
}

// getters
export const getters = {
    user: state => state.user,
    token: state => state.token,
    check: state => state.user !== null,
    registerUser: state => state.registerUser
}

// mutations
export const mutations = {
    [types.SAVE_TOKEN](state, {token, remember}) {
        state.token = token
        Cookies.set('token', token, {expires: remember ? 365 : null})
    },

    [types.FETCH_USER_SUCCESS](state, {user}) {
        state.user = user
    },

    [types.FETCH_USER_FAILURE](state) {
        state.token = null
        Cookies.remove('token')
    },

    [types.LOGOUT](state) {
        axios.defaults.headers.Authorization = "Bearer " + state.token;

        axios.post('/api/logout');
        state.user = null
        state.token = null

        Cookies.remove('token')
    },
    [types.UPDATE_USER](state, {user}) {
        state.user = user
    },
    [types.UPDATE_REGISTER_USER](state, user) {
        state.registerUser = user
    }
}

// actions
export const actions = {
    saveToken({commit, dispatch}, payload) {
        commit(types.SAVE_TOKEN, payload)
    },

    async fetchUser({commit},token) {
        try {
            axios.defaults.headers.Authorization = "Bearer " + token;
            const {data} = await axios.get('/api/user')

            commit(types.FETCH_USER_SUCCESS, {user: data})
        } catch (e) {
            commit(types.FETCH_USER_FAILURE)
        }
    },

    updateUser({commit}, payload) {
        commit(types.UPDATE_USER, payload)
    },

    async logout({commit}) {
        try {
            commit(types.LOGOUT)
        } catch (e) {
            console.log(e);
        }
    },

    async fetchOauthUrl(ctx, {provider}) {
        const {data} = await axios.post(`/api/oauth/${provider}`)

        return data.url
    },

    updateRegisterUser({commit}, user){
        commit(types.UPDATE_REGISTER_USER, user)
    },

    resetRegisterUser({commit}){
        const user = {
            lastName: '',
            firstName: '',
            email: '',
            companyName:'',
            password: '',
            password_confirmation: '',
            phone: '',
            address: '',
            country_id: 1,
            type: 1,
            website: '',
            photo: '',
            device_name: ''
        };

        commit(types.UPDATE_REGISTER_USER, user)
    }
}
