import { login, logout, getInfo, updateProfile, changePassword } from '@/api/auth'
import { getToken, setToken, removeToken } from '@/utils/auth'

const state = {
  token: getToken(),
  userInfo: null
}

const mutations = {
  SET_TOKEN: (state, token) => {
    state.token = token
  },
  SET_USER_INFO: (state, userInfo) => {
    state.userInfo = userInfo
  }
}

const actions = {
  login({ commit }, userInfo) {
    const { username, password } = userInfo
    return new Promise((resolve, reject) => {
      login({ username: username.trim(), password: password })
        .then(response => {
          const { access_token } = response
          commit('SET_TOKEN', access_token)
          setToken(access_token)
          resolve()
        })
        .catch(error => {
          console.error('Login API error:', error)
          reject(error)
        })
    })
  },

  getInfo({ commit }) {
    return new Promise((resolve, reject) => {
      getInfo()
        .then(response => {
          const user = response.user || response
          
          if (!user) {
            console.error('User is null or undefined')
            reject('获取用户信息失败，请重新登录')
          }
          commit('SET_USER_INFO', user)
          resolve(user)
        })
        .catch(error => {
          console.error('getInfo API error:', error)
          reject(error)
        })
    })
  },

  logout({ commit, dispatch }) {
    return new Promise((resolve, reject) => {
      logout()
        .then(() => {
          commit('SET_TOKEN', '')
          commit('SET_USER_INFO', null)
          removeToken()
          dispatch('permission/clearMenus', null, { root: true })
          resolve()
        })
        .catch(error => {
          reject(error)
        })
    })
  },

  updateProfile({ commit }, data) {
    return new Promise((resolve, reject) => {
      updateProfile(data)
        .then(response => {
          const user = response.user || response
          commit('SET_USER_INFO', user)
          resolve(user)
        })
        .catch(error => {
          reject(error)
        })
    })
  },

  changePassword(data) {
    return new Promise((resolve, reject) => {
      changePassword(data)
        .then(() => {
          resolve()
        })
        .catch(error => {
          reject(error)
        })
    })
  },

  resetToken({ commit, dispatch }) {
    return new Promise(resolve => {
      commit('SET_TOKEN', '')
      commit('SET_USER_INFO', null)
      removeToken()
      dispatch('permission/clearMenus', null, { root: true })
      resolve()
    })
  }
}

export default {
  namespaced: true,
  state,
  mutations,
  actions
}
