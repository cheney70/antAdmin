import request from '@/utils/request'

export function getList(params) {
  return request({
    url: '/system/operation-logs',
    method: 'get',
    params
  })
}

export function getDetail(id) {
  return request({
    url: `/system/operation-logs/${id}`,
    method: 'get'
  })
}

export function remove(id) {
  return request({
    url: `/system/operation-logs/${id}`,
    method: 'delete'
  })
}

export function batchDestroy(ids) {
  return request({
    url: '/system/operation-logs/batch',
    method: 'post',
    data: { ids }
  })
}

export function clear() {
  return request({
    url: '/system/operation-logs/clear',
    method: 'delete'
  })
}

export function exportLogs(params) {
  return request({
    url: '/system/operation-logs/export',
    method: 'get',
    params,
    responseType: 'blob'
  })
}
