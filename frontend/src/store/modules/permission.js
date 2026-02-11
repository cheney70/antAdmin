import { constantRoutes } from '@/router'
import { getUserMenus } from '@/api/menu'

function filterAsyncRoutes(routes, permissions) {
  const res = []
  routes.forEach(route => {
    const tmp = { ...route }
    if (hasPermission(permissions, tmp)) {
      if (tmp.children) {
        tmp.children = filterAsyncRoutes(tmp.children, permissions)
      }
      res.push(tmp)
    }
  })
  return res
}

function hasPermission(permissions, route) {
  if (route.meta && route.meta.permission) {
    return permissions.includes(route.meta.permission)
  }
  return true
}

const state = {
  routes: [],
  addRoutes: [],
  permissions: [],
  menus: [],
  menusLoaded: false
}

const mutations = {
  SET_ROUTES: (state, routes) => {
    state.addRoutes = routes
    state.routes = constantRoutes.concat(routes)
  },
  SET_PERMISSIONS: (state, permissions) => {
    state.permissions = permissions
  },
  SET_MENUS: (state, menus) => {
    state.menus = menus
    state.menusLoaded = true
  },
  CLEAR_MENUS: (state) => {
    state.menus = []
    state.menusLoaded = false
  },
  RESET_ROUTES: (state) => {
    state.routes = []
    state.addRoutes = []
  }
}

const actions = {
  generateRoutes({ commit }, permissions) {
    return new Promise(resolve => {
      commit('SET_PERMISSIONS', permissions)
      const accessedRoutes = filterAsyncRoutes(constantRoutes, permissions)
      commit('SET_ROUTES', accessedRoutes)
      resolve(accessedRoutes)
    })
  },

  async fetchUserMenus({ commit, state }) {
    try {
      if (state.menusLoaded && state.menus.length > 0) {
        return state.menus
      }
      
      const response = await getUserMenus()
      commit('SET_MENUS', response)
      return response
    } catch (error) {
      console.error('获取用户菜单失败:', error)
      commit('CLEAR_MENUS')
      return []
    }
  },

  clearMenus({ commit }) {
    commit('CLEAR_MENUS')
  }
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}
