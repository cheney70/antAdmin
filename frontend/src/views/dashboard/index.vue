<template>
  <div class="dashboard-container">
    <a-row :gutter="20">
      <a-col :span="6">
        <a-card>
          <a-statistic
            title="总用户数"
            :value="statistics.userCount"
            :value-style="{ color: '#3f8600' }"
          >
            <template #prefix>
              <a-icon type="user" />
            </template>
          </a-statistic>
        </a-card>
      </a-col>
      <a-col :span="6">
        <a-card>
          <a-statistic
            title="总角色数"
            :value="statistics.roleCount"
            :value-style="{ color: '#cf1322' }"
          >
            <template #prefix>
              <a-icon type="team" />
            </template>
          </a-statistic>
        </a-card>
      </a-col>
      <a-col :span="6">
        <a-card>
          <a-statistic
            title="总菜单数"
            :value="statistics.menuCount"
            :value-style="{ color: '#1890ff' }"
          >
            <template #prefix>
              <a-icon type="menu" />
            </template>
          </a-statistic>
        </a-card>
      </a-col>
      <a-col :span="6">
        <a-card>
          <a-statistic
            title="今日操作"
            :value="statistics.todayLogCount"
            :value-style="{ color: '#722ed1' }"
          >
            <template #prefix>
              <a-icon type="file-text" />
            </template>
          </a-statistic>
        </a-card>
      </a-col>
    </a-row>

    <a-row :gutter="20" style="margin-top: 20px;">
      <a-col :span="24">
        <a-card title="欢迎使用 Ant Admin System">
          <p>这是一个基于 Ant Design Pro Vue 的后台管理系统。</p>
          <p>技术栈：</p>
          <ul>
            <li>前端：Vue 2.6 + Ant Design Vue</li>
            <li>后端：Laravel 8 + PHP 7.4</li>
            <li>数据库：MySQL</li>
            <li>缓存：Redis</li>
            <li>认证：JWT</li>
          </ul>
        </a-card>
      </a-col>
    </a-row>
  </div>
</template>

<script>
export default {
  name: 'Dashboard',
  data() {
    return {
      statistics: {
        userCount: 0,
        roleCount: 0,
        menuCount: 0,
        todayLogCount: 0
      }
    }
  },
  created() {
    this.fetchStatistics()
  },
  methods: {
    fetchStatistics() {
      this.statistics = {
        userCount: 100,
        roleCount: 5,
        menuCount: 20,
        todayLogCount: 50
      }
    }
  }
}
</script>

<style lang="less" scoped>
.dashboard-container {
  padding: 20px;
}
</style>