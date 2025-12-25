import store from '~/store'

export default (to, from, next) => {
    if(store.getters['auth/user']){
        if (store.getters['auth/user'].user_type.type === 'Admin' || store.getters['auth/user'].user_type.id === 3) {
            next()
        } else {
            next({name: 'admin.login'});
        }
    }else{
        next({name: 'admin.login'});
    }

}
