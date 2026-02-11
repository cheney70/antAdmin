<template>
  <div class="dashboard-container">
    <a-row :gutter="20">
      <a-col :span="6">
        <a-card title="管理员总数" :bordered="false">
          <a-statistic :value="statistics.adminCount" />
        </a-card>
      </a-col>
      <a-col :span="6">
        <a-card title="角色总数" :bordered="false">
          <a-statistic :value="statistics.roleCount" />
        </a-card>
      </a-col>
      <a-col :span="6">
        <a-card title="权限总数" :bordered="false">
          <a-statistic :value="statistics.permissionCount" />
        </a-card>
      </a-col>
      <a-col :span="6">
        <a-card title="菜单总数" :bordered="false">
          <a-statistic :value="statistics.menuCount" />
        </a-card>
      </a-col>
    </a-row>

    <a-row :gutter="20" style="margin-top: 20px;">
      <a-col :span="24">
        <a-card title="欢迎回来" :bordered="false">
          <p>欢迎来到 Ant Admin 管理系统！</p>
          <p>用户名：{{ userInfo.username }}</p>
          <p>邮箱：{{ userInfo.email }}</p>
        </a-card>
      </a-col>
    </a-row>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'

export default {
  name: 'DashboardPage',
  data() {
    return {
      statistics: {
        adminCount: 0,
        roleCount: 0,
        permissionCount: 0,
        menuCount: 0
      }
    }
  },
  computed: {
    ...mapGetters([
      'userInfo'
    ])
  },
  created() {
    this.fetchStatistics()
  },
  methods: {
    async fetchStatistics() {
      try {
        this.statistics.adminCount = 4
        this.statistics.roleCount = 4
        this.statistics.permissionCount = 18
        this.statistics.menuCount = 6
      } catch (error) {
        console.error('获取统计数据失败:', error)
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.dashboard-container {
  padding: 20px;
  background-color: #f0f2f5;
  min-height: calc(100vh - 50px);
  
  :deep(.ant-card) {
    border-radius: 4px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
    
    .ant-card-head {
      border-bottom: 1px solid #f0f0f0;
      
      .ant-card-head-title {
        font-size: 16px;
        font-weight: 500;
        color: rgba(0, 0, 0, 0.85);
      }
    }
    
    .ant-card-body {
      padding: 24px;
    }
  }
  
  :deep(.ant-statistic) {
    .ant-statistic-title {
      font-size: 14px;
      color: rgba(0, 0, 0, 0.45);
      margin-bottom: 4px;
    }
    
    .ant-statistic-content {
      font-size: 24px;
      font-weight: 600;
      color: rgba(0, 0, 0, 0.85);
    }
  }
  
  :deep(.ant-row) {
    margin-left: -10px !important;
    margin-right: -10px !important;
  }
  
  :deep(.ant-col) {
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
}
</style>
