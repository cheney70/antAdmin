import axios from 'axios'
import { message } from 'ant-design-vue'
import store from '@/store'
import { getToken } from '@/utils/auth'

const service = axios.create({
  baseURL: '/api',
  timeout: 15000
})

service.interceptors.request.use(
  config => {
    if (store.getters.token) {
      config.headers['Authorization'] = 'Bearer ' + getToken()
    }
    return config
  },
  error => {
    console.log(error)
    return Promise.reject(error)
  }
)

service.interceptors.response.use(
  response => {
    const res = response.data
    
    if (res.code === 10000) {
      return res.data
    } else {
      message.error(res.message || 'Error')
      return Promise.reject(new Error(res.message || 'Error'))
    }
  },
  error => {
    console.log('err' + error)
    
    if (error.response) {
      if (error.response.status === 401) {
        message.error('登录已过期，请重新登录')
        store.dispatch('user/resetToken')
        location.href = '/login'
      } else if (error.response.status === 403) {
        message.error('没有权限访问')
      } else if (error.response.status === 422) {
        message.error('参数验证失败')
      } else {
        message.error(error.response.data?.message || '请求失败')
      }
    } else {
      message.error('网络错误')
    }
    
    return Promise.reject(error)
  }
)

export default service