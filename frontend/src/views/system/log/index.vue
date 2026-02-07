<template>
  <div class="log-container">
    <a-card>
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="6" :sm="24">
              <a-form-item label="用户名">
                <a-input v-model="queryParam.username" placeholder="请输入用户名" />
              </a-form-item>
            </a-col>
            <a-col :md="6" :sm="24">
              <a-form-item label="模块">
                <a-input v-model="queryParam.module" placeholder="请输入模块" />
              </a-form-item>
            </a-col>
            <a-col :md="6" :sm="24">
              <a-form-item label="操作类型">
                <a-input v-model="queryParam.action" placeholder="请输入操作类型" />
              </a-form-item>
            </a-col>
            <a-col :md="6" :sm="24">
              <a-form-item label="状态">
                <a-select v-model="queryParam.status" placeholder="请选择状态" allow-clear>
                  <a-select-option :value="1">成功</a-select-option>
                  <a-select-option :value="0">失败</a-select-option>
                </a-select>
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="操作时间">
                <a-range-picker
                  v-model="dateRange"
                  :ranges="{
                    '今天': [moment().startOf('day'), moment().endOf('day')],
                    '本周': [moment().startOf('week'), moment().endOf('week')],
                    '本月': [moment().startOf('month'), moment().endOf('month')]
                  }"
                  format="YYYY-MM-DD"
                  @change="handleDateChange"
                />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <span class="table-page-search-submitButtons">
                <a-button type="primary" @click="handleSearch">查询</a-button>
                <a-button style="margin-left: 8px" @click="resetSearchForm">重置</a-button>
                <a-button style="margin-left: 8px" type="danger" @click="handleClearLogs">清理日志</a-button>
              </span>
            </a-col>
          </a-row>
        </a-form>
      </div>

      <a-row :gutter="16" style="margin-bottom: 20px">
        <a-col :span="6">
          <a-card>
            <a-statistic title="总记录数" :value="statistics.total" />
          </a-card>
        </a-col>
        <a-col :span="6">
          <a-card>
            <a-statistic title="成功次数" :value="statistics.success" :value-style="{ color: '#3f8600' }" />
          </a-card>
        </a-col>
        <a-col :span="6">
          <a-card>
            <a-statistic title="失败次数" :value="statistics.failed" :value-style="{ color: '#cf1322' }" />
          </a-card>
        </a-col>
        <a-col :span="6">
          <a-card>
            <a-statistic title="成功率" :value="successRate" suffix="%" :precision="2" />
          </a-card>
        </a-col>
      </a-row>

      <a-table
        :columns="columns"
        :data-source="dataSource"
        :pagination="pagination"
        :loading="loading"
        @change="handleTableChange"
        row-key="id"
        :scroll="{ x: 1500 }"
      >
        <template slot="status" slot-scope="text">
          <a-tag :color="text === 1 ? 'green' : 'red'">
            {{ text === 1 ? '成功' : '失败' }}
          </a-tag>
        </template>
        <template slot="action" slot-scope="text, record">
          <a @click="handleView(record)">查看</a>
          <a-divider type="vertical" />
          <a-popconfirm title="确定删除吗？" @confirm="handleDelete(record.id)">
            <a style="color: red">删除</a>
          </a-popconfirm>
        </template>
      </a-table>
    </a-card>

    <a-modal
      title="日志详情"
      :visible="detailModalVisible"
      width="800px"
      @cancel="detailModalVisible = false"
      :footer="null"
    >
      <a-descriptions bordered :column="1">
        <a-descriptions-item label="ID">{{ currentLog.id }}</a-descriptions-item>
        <a-descriptions-item label="用户名">{{ currentLog.username }}</a-descriptions-item>
        <a-descriptions-item label="模块">{{ currentLog.module }}</a-descriptions-item>
        <a-descriptions-item label="操作类型">{{ currentLog.action }}</a-descriptions-item>
        <a-descriptions-item label="请求方法">
          <a-tag :color="getMethodColor(currentLog.method)">{{ currentLog.method }}</a-tag>
        </a-descriptions-item>
        <a-descriptions-item label="请求URL">{{ currentLog.url }}</a-descriptions-item>
        <a-descriptions-item label="请求参数">
          <pre style="max-height: 200px; overflow: auto">{{ formatJson(currentLog.params) }}</pre>
        </a-descriptions-item>
        <a-descriptions-item label="IP地址">{{ currentLog.ip }}</a-descriptions-item>
        <a-descriptions-item label="用户代理">{{ currentLog.user_agent }}</a-descriptions-item>
        <a-descriptions-item label="状态">
          <a-tag :color="currentLog.status === 1 ? 'green' : 'red'">
            {{ currentLog.status === 1 ? '成功' : '失败' }}
          </a-tag>
        </a-descriptions-item>
        <a-descriptions-item label="错误信息" v-if="currentLog.error_msg">
          <span style="color: red">{{ currentLog.error_msg }}</span>
        </a-descriptions-item>
        <a-descriptions-item label="创建时间">{{ currentLog.created_at }}</a-descriptions-item>
      </a-descriptions>
    </a-modal>

    <a-modal
      title="清理日志"
      :visible="clearModalVisible"
      @ok="handleClearConfirm"
      @cancel="clearModalVisible = false"
    >
      <a-form-model :model="clearForm" :label-col="{ span: 5 }" :wrapper-col="{ span: 18 }">
        <a-form-model-item label="保留天数">
          <a-input-number v-model="clearForm.days" :min="1" :max="365" style="width: 100%" />
          <span style="margin-left: 10px">天</span>
        </a-form-model-item>
        <a-alert message="清理操作不可恢复，请谨慎操作" type="warning" show-icon />
      </a-form-model>
    </a-modal>
  </div>
</template>

<script>
import moment from 'moment'
import { getLogList, getLogStatistics, deleteLog, clearLogs } from '@/api/log'

const columns = [
  {
    title: 'ID',
    dataIndex: 'id',
    width: 80,
    fixed: 'left'
  },
  {
    title: '用户名',
    dataIndex: 'username',
    width: 120
  },
  {
    title: '模块',
    dataIndex: 'module',
    width: 120
  },
  {
    title: '操作类型',
    dataIndex: 'action',
    width: 100
  },
  {
    title: '请求方法',
    dataIndex: 'method',
    width: 100
  },
  {
    title: '请求URL',
    dataIndex: 'url',
    width: 300,
    ellipsis: true
  },
  {
    title: 'IP地址',
    dataIndex: 'ip',
    width: 140
  },
  {
    title: '状态',
    dataIndex: 'status',
    width: 80,
    scopedSlots: { customRender: 'status' }
  },
  {
    title: '创建时间',
    dataIndex: 'created_at',
    width: 180
  },
  {
    title: '操作',
    key: 'action',
    width: 120,
    fixed: 'right',
    scopedSlots: { customRender: 'action' }
  }
]

export default {
  name: 'Log',
  data() {
    return {
      columns,
      dataSource: [],
      loading: false,
      pagination: {
        current: 1,
        pageSize: 10,
        total: 0
      },
      queryParam: {
        username: '',
        module: '',
        action: '',
        status: undefined,
        start_date: '',
        end_date: ''
      },
      dateRange: null,
      statistics: {
        total: 0,
        success: 0,
        failed: 0
      },
      detailModalVisible: false,
      currentLog: {},
      clearModalVisible: false,
      clearForm: {
        days: 30
      }
    }
  },
  computed: {
    successRate() {
      if (this.statistics.total === 0) return 0
      return (this.statistics.success / this.statistics.total * 100).toFixed(2)
    }
  },
  created() {
    this.fetchData()
    this.fetchStatistics()
  },
  methods: {
    moment,
    fetchData() {
      this.loading = true
      const params = {
        ...this.queryParam,
        page: this.pagination.current,
        per_page: this.pagination.pageSize
      }
      getLogList(params).then(res => {
        this.dataSource = res.data
        this.pagination.total = res.total
        this.loading = false
      }).catch(() => {
        this.loading = false
      })
    },
    fetchStatistics() {
      getLogStatistics().then(res => {
        this.statistics = res
      })
    },
    handleSearch() {
      this.pagination.current = 1
      this.fetchData()
      this.fetchStatistics()
    },
    resetSearchForm() {
      this.queryParam = {
        username: '',
        module: '',
        action: '',
        status: undefined,
        start_date: '',
        end_date: ''
      }
      this.dateRange = null
      this.pagination.current = 1
      this.fetchData()
      this.fetchStatistics()
    },
    handleDateChange(dates, dateStrings) {
      if (dates && dates.length === 2) {
        this.queryParam.start_date = dateStrings[0]
        this.queryParam.end_date = dateStrings[1]
      } else {
        this.queryParam.start_date = ''
        this.queryParam.end_date = ''
      }
    },
    handleTableChange(pagination) {
      this.pagination = pagination
      this.fetchData()
    },
    handleView(record) {
      this.currentLog = record
      this.detailModalVisible = true
    },
    handleDelete(id) {
      deleteLog(id).then(() => {
        this.$message.success('删除成功')
        this.fetchData()
        this.fetchStatistics()
      })
    },
    handleClearLogs() {
      this.clearModalVisible = true
    },
    handleClearConfirm() {
      clearLogs({ days: this.clearForm.days }).then(() => {
        this.$message.success('清理成功')
        this.clearModalVisible = false
        this.fetchData()
        this.fetchStatistics()
      })
    },
    getMethodColor(method) {
      const colors = {
        GET: 'green',
        POST: 'blue',
        PUT: 'orange',
        DELETE: 'red',
        PATCH: 'purple'
      }
      return colors[method] || 'default'
    },
    formatJson(json) {
      if (typeof json === 'string') {
        try {
          return JSON.stringify(JSON.parse(json), null, 2)
        } catch (e) {
          return json
        }
      }
      return JSON.stringify(json, null, 2)
    }
  }
}
</script>

<style lang="less" scoped>
.log-container {
  padding: 20px;
}

.table-page-search-wrapper {
  margin-bottom: 20px;
}

pre {
  background: #f5f5f5;
  padding: 10px;
  border-radius: 4px;
  margin: 0;
}
</style>