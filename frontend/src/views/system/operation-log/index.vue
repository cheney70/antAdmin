<template>
  <div class="app-container">
    <a-card :bordered="false">
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="用户名">
                <a-input v-model:value="queryParam.username" placeholder="请输入用户名" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="模块">
                <a-input v-model:value="queryParam.module" placeholder="请输入模块" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="操作">
                <a-input v-model:value="queryParam.action" placeholder="请输入操作" />
              </a-form-item>
            </a-col>
          </a-row>
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="开始时间">
                <a-date-picker
                  v-model:value="queryParam.start_date"
                  format="YYYY-MM-DD"
                  placeholder="请选择开始时间"
                  style="width: 100%"
                />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="结束时间">
                <a-date-picker
                  v-model:value="queryParam.end_date"
                  format="YYYY-MM-DD"
                  placeholder="请选择结束时间"
                  style="width: 100%"
                />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <span class="table-page-search-submitButtons">
                <a-button type="primary" @click="handleSearch">查询</a-button>
                <a-button style="margin-left: 8px" @click="resetSearchForm">重置</a-button>
              </span>
            </a-col>
          </a-row>
        </a-form>
      </div>

      <a-table
        :columns="columns"
        :data-source="dataSource"
        :loading="loading"
        :pagination="pagination"
        row-key="id"
        @change="handleTableChange"
      >
        <template #bodyCell="{ column, record }">
          <template v-if="column.dataIndex === 'status'">
            <a-tag :color="record.status === 1 ? 'green' : 'red'">
              {{ record.status === 1 ? '成功' : '失败' }}
            </a-tag>
          </template>
          <template v-else-if="column.dataIndex === 'params'">
            <a-button type="link" size="small" @click="showParams(record.params)">查看</a-button>
          </template>
          <template v-else-if="column.dataIndex === 'created_at'">
            {{ formatDateTime(record.created_at) }}
          </template>
        </template>
      </a-table>
    </a-card>

    <a-modal
      title="请求参数"
      :visible="paramsModalVisible"
      @cancel="paramsModalVisible = false"
      width="600px"
    >
      <pre style="max-height: 400px; overflow: auto;">{{ currentParams }}</pre>
    </a-modal>
  </div>
</template>

<script>
import { getList } from '@/api/operation-log'
import moment from 'moment'

export default {
  name: 'OperationLog',
  data() {
    return {
      queryParam: {
        username: '',
        module: '',
        action: '',
        start_date: null,
        end_date: null,
        page: 1,
        per_page: 15
      },
      columns: [
        { title: 'ID', dataIndex: 'id', width: 80 },
        { title: '用户名', dataIndex: 'username', width: 120 },
        { title: '模块', dataIndex: 'module', width: 120 },
        { title: '操作', dataIndex: 'action', width: 120 },
        { title: '请求方法', dataIndex: 'method', width: 100 },
        { title: '请求URL', dataIndex: 'url', width: 300, ellipsis: true },
        { title: 'IP地址', dataIndex: 'ip', width: 150 },
        { title: '状态', dataIndex: 'status', scopedSlots: { customRender: 'status' }, width: 80 },
        { title: '请求参数', dataIndex: 'params', scopedSlots: { customRender: 'params' }, width: 100 },
        { title: '操作时间', dataIndex: 'created_at', width: 180 }
      ],
      dataSource: [],
      loading: false,
      pagination: {
        current: 1,
        pageSize: 15,
        total: 0,
        showSizeChanger: true,
        showTotal: total => `共 ${total} 条`
      },
      paramsModalVisible: false,
      currentParams: ''
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    formatDateTime(dateTime) {
      if (!dateTime) return '-'
      const date = new Date(dateTime)
      const year = date.getFullYear()
      const month = String(date.getMonth() + 1).padStart(2, '0')
      const day = String(date.getDate()).padStart(2, '0')
      const hours = String(date.getHours()).padStart(2, '0')
      const minutes = String(date.getMinutes()).padStart(2, '0')
      const seconds = String(date.getSeconds()).padStart(2, '0')
      return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`
    },
    async fetchData() {
      this.loading = true
      try {
        const params = { ...this.queryParam }
        if (params.start_date) {
          params.start_date = moment(params.start_date).format('YYYY-MM-DD')
        }
        if (params.end_date) {
          params.end_date = moment(params.end_date).format('YYYY-MM-DD')
        }
        const response = await getList(params)
        this.dataSource = Array.isArray(response.data) ? response.data : []
        this.pagination.total = response.total || 0
      } catch (error) {
        console.error('获取操作日志失败:', error)
        this.dataSource = []
        this.pagination.total = 0
      } finally {
        this.loading = false
      }
    },
    handleSearch() {
      this.queryParam.page = 1
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        username: '',
        module: '',
        action: '',
        start_date: null,
        end_date: null,
        page: 1,
        per_page: 15
      }
      this.fetchData()
    },
    showParams(params) {
      this.currentParams = params ? JSON.stringify(JSON.parse(params), null, 2) : '-'
      this.paramsModalVisible = true
    },
    handleTableChange(pagination) {
      this.queryParam.page = pagination.current
      this.queryParam.per_page = pagination.pageSize
      this.fetchData()
    }
  }
}
</script>

<style lang="scss" scoped>
.table-page-search-wrapper {
  margin-bottom: 20px;
  
  .table-page-search-submitButtons {
    display: block;
    margin-bottom: 24px;
    white-space: nowrap;
  }
}
</style>
