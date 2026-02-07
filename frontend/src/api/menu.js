import request from '@/utils/request'

export function getMenuList(params) {
  return request({
    url: '/menus',
    method: 'get',
    params
  })
}

export function createMenu(data) {
  return request({
    url: '/menus',
    method: 'post',
    data
  })
}

export function updateMenu(id, data) {
  return request({
    url: `/menus/${id}`,
    method: 'put',
    data
  })
}

export function deleteMenu(id) {
  return request({
    url: `/menus/${id}`,
    method: 'delete'
  })
}

export function getUserMenus() {
  return request({
    url: '/user-menus',
    method: 'get'
  })
}