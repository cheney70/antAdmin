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
              <a-form-item label="姓名">
                <a-input v-model:value="queryParam.name" placeholder="请输入姓名" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="状态">
                <a-select v-model:value="queryParam.status" placeholder="请选择状态" allow-clear>
                  <a-select-option :value="1">启用</a-select-option>
                  <a-select-option :value="0">禁用</a-select-option>
                </a-select>
              </a-form-item>
            </a-col>
          </a-row>
          <a-row :gutter="48">
            <a-col :md="24" :sm="24">
              <span class="table-page-search-submitButtons">
                <a-button type="primary" @click="handleSearch">查询</a-button>
                <a-button style="margin-left: 8px" @click="resetSearchForm">重置</a-button>
                <a-button type="primary" style="margin-left: 8px" @click="handleAdd">新增</a-button>
              </span>
            </a-col>
          </a-row>
        </a-form>
      </div>

      <a-table
        :columns="columns"
        :data-source="dataSource || []"
        :loading="loading"
        :pagination="pagination"
        row-key="id"
        @change="handleTableChange"
      >
        <template #bodyCell="{ column, record }">
          <template v-if="column.dataIndex === 'status'">
            <a-tag :color="record.status === 1 ? 'green' : 'red'">
              {{ record.status === 1 ? '启用' : '禁用' }}
            </a-tag>
          </template>
          <template v-else-if="column.dataIndex === 'roles'">
            <template v-if="record && record.roles && Array.isArray(record.roles) && record.roles.length > 0">
              <a-tag v-for="role in record.roles" :key="role.id" color="blue">
                {{ getRoleName(role) }}
              </a-tag>
            </template>
            <template v-else>
              <span style="color: #999;">无角色</span>
            </template>
          </template>
          <template v-else-if="column.dataIndex === 'last_login_at'">
            {{ formatDateTime(record.last_login_at) }}
          </template>
          <template v-else-if="column.key === 'action'">
            <a @click="handleEdit(record)">编辑</a>
            <a-divider type="vertical" />
            <a @click="handleAssignRoles(record)">分配角色</a>
            <a-divider type="vertical" />
            <a @click="handleResetPassword(record)">重置密码</a>
            <a-divider type="vertical" />
            <a-popconfirm title="确定要删除吗？" @confirm="handleDelete(record)">
              <a>删除</a>
            </a-popconfirm>
          </template>
        </template>
      </a-table>
    </a-card>

    <a-modal
      :title="modalTitle"
      :visible="modalVisible"
      :confirm-loading="modalLoading"
      @ok="handleModalOk"
      @cancel="handleModalCancel"
    >
      <a-form
        ref="form"
        :model="form"
        :rules="rules"
        :label-col="{ span: 5 }"
        :wrapper-col="{ span: 18 }"
      >
        <a-form-item label="用户名" name="username">
          <a-input v-model:value="form.username" placeholder="请输入用户名" :disabled="form.id" />
        </a-form-item>
        <a-form-item label="姓名" name="name">
          <a-input v-model:value="form.name" placeholder="请输入姓名" />
        </a-form-item>
        <a-form-item label="邮箱" name="email">
          <a-input v-model:value="form.email" placeholder="请输入邮箱" />
        </a-form-item>
        <a-form-item label="手机号" name="phone">
          <a-input v-model:value="form.phone" placeholder="请输入手机号" />
        </a-form-item>
        <a-form-item v-if="!form.id" label="密码" name="password">
          <a-input-password v-model:value="form.password" placeholder="请输入密码" />
        </a-form-item>
        <a-form-item label="状态" name="status">
          <a-radio-group v-model:value="form.status">
            <a-radio :value="1">启用</a-radio>
            <a-radio :value="0">禁用</a-radio>
          </a-radio-group>
        </a-form-item>
      </a-form>
    </a-modal>

    <a-modal
      title="分配角色"
      :visible="roleModalVisible"
      :confirm-loading="roleModalLoading"
      @ok="handleRoleModalOk"
      @cancel="handleRoleModalCancel"
    >
      <a-checkbox-group v-model:value="selectedRoles">
        <a-checkbox v-for="role in roleList" :key="role.id" :value="role.id">
          {{ role.name }}
        </a-checkbox>
      </a-checkbox-group>
    </a-modal>

    <a-modal
      title="重置密码"
      :visible="passwordModalVisible"
      :confirm-loading="passwordModalLoading"
      @ok="handlePasswordModalOk"
      @cancel="handlePasswordModalCancel"
    >
      <a-form
        ref="passwordForm"
        :model="passwordForm"
        :rules="passwordRules"
        :label-col="{ span: 5 }"
        :wrapper-col="{ span: 18 }"
      >
        <a-form-item label="新密码" name="password">
          <a-input-password v-model:value="passwordForm.password" placeholder="请输入新密码" />
        </a-form-item>
      </a-form>
    </a-modal>
  </div>
</template>

<script>
import { getList, create, update, remove, assignRoles, resetPassword } from '@/api/admin'
import { getList as getRoleList } from '@/api/role'

export default {
  name: 'AdminManagement',
  data() {
    return {
      queryParam: {
        username: '',
        name: '',
        status: undefined,
        page: 1,
        per_page: 15
      },
      columns: [
        { title: 'ID', dataIndex: 'id', width: 80 },
        { title: '用户名', dataIndex: 'username', width: 120 },
        { title: '姓名', dataIndex: 'name', width: 120 },
        { title: '邮箱', dataIndex: 'email', width: 180 },
        { title: '手机号', dataIndex: 'phone', width: 120 },
        { title: '状态', dataIndex: 'status', scopedSlots: { customRender: 'status' }, width: 80 },
        { title: '角色', dataIndex: 'roles', scopedSlots: { customRender: 'roles' }, width: 200 },
        { title: '最后登录时间', dataIndex: 'last_login_at', width: 180 },
        { title: '操作', key: 'action', scopedSlots: { customRender: 'action' }, width: 250, fixed: 'right' }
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
      modalVisible: false,
      modalTitle: '新增用户',
      modalLoading: false,
      form: {
        id: null,
        username: '',
        name: '',
        email: '',
        phone: '',
        password: '',
        status: 1
      },
      rules: {
        username: [{ required: true, message: '请输入用户名', trigger: 'blur' }],
        name: [{ required: true, message: '请输入姓名', trigger: 'blur' }],
        email: [{ required: true, message: '请输入邮箱', trigger: 'blur' }],
        phone: [{ required: true, message: '请输入手机号', trigger: 'blur' }],
        password: [{ required: true, message: '请输入密码', trigger: 'blur' }]
      },
      roleModalVisible: false,
      roleModalLoading: false,
      selectedRoles: [],
      roleList: [],
      currentUserId: null,
      passwordModalVisible: false,
      passwordModalLoading: false,
      passwordForm: {
        password: ''
      },
      passwordRules: {
        password: [{ required: true, message: '请输入新密码', trigger: 'blur' }]
      }
    }
  },
  created() {
    this.fetchData()
    this.fetchRoleList()
  },
  methods: {
    toggleSideBar() {
      this.$store.dispatch('app/toggleSideBar')
    },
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
    getRoleName(role) {
      return role.name || role.code || role.description || JSON.stringify(role)
    },
    async fetchData() {
      this.loading = true
      try {
        const response = await getList(this.queryParam)
        this.dataSource = Array.isArray(response.data) ? response.data : []
        this.pagination.total = response.total || 0
      } catch (error) {
        console.error('获取用户列表失败:', error)
        this.dataSource = []
        this.pagination.total = 0
      } finally {
        this.loading = false
      }
    },
    async fetchRoleList() {
      try {
        const response = await getRoleList()
        this.roleList = response.data
      } catch (error) {
        console.error('获取角色列表失败:', error)
      }
    },
    handleSearch() {
      this.queryParam.page = 1
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        username: '',
        name: '',
        status: undefined,
        page: 1,
        per_page: 15
      }
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新增用户'
      this.form = {
        id: null,
        username: '',
        name: '',
        email: '',
        phone: '',
        password: '',
        status: 1
      }
      this.modalVisible = true
    },
    handleEdit(record) {
      this.modalTitle = '编辑用户'
      this.form = {
        id: record.id,
        username: record.username,
        name: record.name,
        email: record.email,
        phone: record.phone,
        password: '',
        status: record.status
      }
      this.modalVisible = true
    },
    async handleModalOk() {
      try {
        await this.$refs.form.validate()
        this.modalLoading = true
        try {
          if (this.form.id) {
            await update(this.form.id, this.form)
            this.$message.success('更新成功')
          } else {
            await create(this.form)
            this.$message.success('创建成功')
          }
          this.modalVisible = false
          this.fetchData()
        } catch (error) {
          console.error('操作失败:', error)
        } finally {
          this.modalLoading = false
        }
      } catch (error) {
        console.error('表单验证失败:', error)
      }
    },
    handleModalCancel() {
      this.modalVisible = false
      this.$refs.form.resetFields()
    },
    async handleDelete(record) {
      try {
        await remove(record.id)
        this.$message.success('删除成功')
        await this.$nextTick()
        const index = this.dataSource.findIndex(item => item.id === record.id)
        if (index > -1) {
          this.dataSource.splice(index, 1)
        }
        this.pagination.total--
      } catch (error) {
        console.error('删除失败:', error)
      }
    },
    handleAssignRoles(record) {
      this.currentUserId = record.id
      this.selectedRoles = record.roles.map(role => role.id)
      this.roleModalVisible = true
    },
    async handleRoleModalOk() {
      const roleIds = []
      for (let i = 0; i < this.selectedRoles.length; i++) {
        roleIds.push(this.selectedRoles[i])
      }
      this.roleModalLoading = true
      try {
        await assignRoles(this.currentUserId, { role_ids: roleIds })
        this.$message.success('分配角色成功')
        this.roleModalVisible = false
        this.fetchData()
      } catch (error) {
        console.error('分配角色失败:', error)
      } finally {
        this.roleModalLoading = false
      }
    },
    handleRoleModalCancel() {
      this.roleModalVisible = false
    },
    handleResetPassword(record) {
      this.currentUserId = record.id
      this.passwordForm = {
        password: ''
      }
      this.passwordModalVisible = true
    },
    async handlePasswordModalOk() {
      try {
        await this.$refs.passwordForm.validate()
        this.passwordModalLoading = true
        try {
          await resetPassword(this.currentUserId, this.passwordForm)
          this.$message.success('重置密码成功')
          this.passwordModalVisible = false
        } catch (error) {
          console.error('重置密码失败:', error)
        } finally {
          this.passwordModalLoading = false
        }
      } catch (error) {
        console.error('表单验证失败:', error)
      }
    },
    handlePasswordModalCancel() {
      this.passwordModalVisible = false
      this.$refs.passwordForm.resetFields()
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
