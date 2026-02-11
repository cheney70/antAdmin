import request from '@/utils/request'

export function upload(data) {
  return request({
    url: '/system/upload',
    method: 'post',
    data,
    headers: {
      'Content-Type': 'multipart/form-data'
    }
  })
}
