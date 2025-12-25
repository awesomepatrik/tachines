import store from '~/store'

export default (to, from, next) => {
    if (store.getters['auth/check']) {
        const user = store.getters['auth/user'];
        if (to.name !== 'admin.login') {

            if (user.user_type.id === 1 || user.user_type.type === "Buyer") {
                next({name: 'dashboard.index'})

            } else if (user.user_type.id === 2 || user.user_type.type === "Dealer") {
                next({name: 'dashboard.index'})
            }
        } else {

            if (user.user_type.id === 3 || user.user_type.type === "Admin") {
                next({name: 'admin.dashboard'})
            } else {
                next()
            }
        }

    } else {
        next()
    }
}
