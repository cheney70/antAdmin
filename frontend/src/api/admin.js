import request from '@/utils/request'

export function getList(params) {
  return request({
    url: '/system/admins',
    method: 'get',
    params
  })
}

export function getDetail(id) {
  return request({
    url: `/system/admins/${id}`,
    method: 'get'
  })
}

export function create(data) {
  return request({
    url: '/system/admins',
    method: 'post',
    data
  })
}

export function update(id, data) {
  return request({
    url: `/system/admins/${id}`,
    method: 'put',
    data
  })
}

export function remove(id) {
  return request({
    url: `/system/admins/${id}`,
    method: 'delete'
  })
}

export function assignRoles(id, data) {
  return request({
    url: `/system/admins/${id}/roles`,
    method: 'post',
    data
  })
}

export function resetPassword(id, data) {
  return request({
    url: `/system/admins/${id}/reset-password`,
    method: 'post',
    data
  })
}

export function changeStatus(id, data) {
  return request({
    url: `/system/admins/${id}/change-status`,
    method: 'post',
    data
  })
}
