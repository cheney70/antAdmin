import request from '@/utils/request'

export function login(data) {
  return request({
    url: '/system/auth/login',
    method: 'post',
    data
  })
}

export function logout() {
  return request({
    url: '/system/auth/logout',
    method: 'post'
  })
}

export function getInfo() {
  return request({
    url: '/system/auth/me',
    method: 'get'
  })
}

export function updateProfile(data) {
  return request({
    url: '/system/auth/profile',
    method: 'put',
    data
  })
}

export function changePassword(data) {
  return request({
    url: '/system/auth/change-password',
    method: 'post',
    data
  })
}

export function refreshToken() {
  return request({
    url: '/system/auth/refresh',
    method: 'post'
  })
}
