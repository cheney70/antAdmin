import { createStore } from 'vuex'
import user from './modules/user'
import app from './modules/app'
import permission from './modules/permission'

const store = createStore({
  modules: {
    user,
    app,
    permission
  },
  getters: {
    token: state => state.user.token,
    userInfo: state => state.user.userInfo,
    sidebar: state => state.app.sidebar,
    device: state => state.app.device,
    routes: state => state.permission.routes,
    addRoutes: state => state.permission.addRoutes,
    permission_routes: state => state.permission.routes.length > 0
  }
})

export default store
