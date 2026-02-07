import request from '@/utils/request'

export function getLogList(params) {
  return request({
    url: '/operation-logs',
    method: 'get',
    params
  })
}

export function getLogStatistics() {
  return request({
    url: '/operation-logs/statistics',
    method: 'get'
  })
}

export function deleteLog(id) {
  return request({
    url: `/operation-logs/${id}`,
    method: 'delete'
  })
}

export function clearLogs(params) {
  return request({
    url: '/operation-logs/clear',
    method: 'delete',
    params
  })
}