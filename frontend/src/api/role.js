import request from '@/utils/request'

export function getList(params) {
  return request({
    url: '/system/roles',
    method: 'get',
    params
  })
}

export function getDetail(id) {
  return request({
    url: `/system/roles/${id}`,
    method: 'get'
  })
}

export function create(data) {
  return request({
    url: '/system/roles',
    method: 'post',
    data
  })
}

export function update(id, data) {
  return request({
    url: `/system/roles/${id}`,
    method: 'put',
    data
  })
}

export function remove(id) {
  return request({
    url: `/system/roles/${id}`,
    method: 'delete'
  })
}

export function assignPermissions(id, data) {
  return request({
    url: `/system/roles/${id}/permissions`,
    method: 'post',
    data
  })
}

export function assignUsers(id, data) {
  return request({
    url: `/system/roles/${id}/admins`,
    method: 'post',
    data
  })
}
