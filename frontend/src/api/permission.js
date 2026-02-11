import request from '@/utils/request'

export function getList(params) {
  return request({
    url: '/system/permissions',
    method: 'get',
    params
  })
}

export function getDetail(id) {
  return request({
    url: `/system/permissions/${id}`,
    method: 'get'
  })
}

export function create(data) {
  return request({
    url: '/system/permissions',
    method: 'post',
    data
  })
}

export function update(id, data) {
  return request({
    url: `/system/permissions/${id}`,
    method: 'put',
    data
  })
}

export function remove(id) {
  return request({
    url: `/system/permissions/${id}`,
    method: 'delete'
  })
}
