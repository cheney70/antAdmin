import request from '@/utils/request'

export function getList(params) {
  return request({
    url: '/system/menus',
    method: 'get',
    params
  })
}

export function getDetail(id) {
  return request({
    url: `/system/menus/${id}`,
    method: 'get'
  })
}

export function create(data) {
  return request({
    url: '/system/menus',
    method: 'post',
    data
  })
}

export function update(id, data) {
  return request({
    url: `/system/menus/${id}`,
    method: 'put',
    data
  })
}

export function remove(id) {
  return request({
    url: `/system/menus/${id}`,
    method: 'delete'
  })
}

export function getTree() {
  return request({
    url: '/system/menus/tree',
    method: 'get'
  })
}

export function getUserMenus() {
  return request({
    url: '/system/menus/user',
    method: 'get'
  })
}
