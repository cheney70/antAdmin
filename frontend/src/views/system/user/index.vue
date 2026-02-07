<template>
  <div class="user-container">
    <a-card>
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="用户名">
                <a-input v-model="queryParam.username" placeholder="请输入用户名" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="姓名">
                <a-input v-model="queryParam.name" placeholder="请输入姓名" />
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

      <div class="table-operator">
        <a-button type="primary" icon="plus" @click="handleAdd">新建</a-button>
      </div>

      <a-table
        :columns="columns"
        :data-source="dataSource"
        :pagination="pagination"
        :loading="loading"
        @change="handleTableChange"
        row-key="id"
      >
        <template slot="status" slot-scope="text">
          <a-tag :color="text === 1 ? 'green' : 'red'">
            {{ text === 1 ? '启用' : '禁用' }}
          </a-tag>
        </template>
        <template slot="action" slot-scope="text, record">
          <a @click="handleEdit(record)">编辑</a>
          <a-divider type="vertical" />
          <a @click="handleAssignRoles(record)">分配角色</a>
          <a-divider type="vertical" />
          <a @click="handleResetPassword(record)">重置密码</a>
          <a-divider type="vertical" />
          <a-popconfirm title="确定删除吗？" @confirm="handleDelete(record.id)">
            <a style="color: red">删除</a>
          </a-popconfirm>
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
      <a-form-model ref="form" :model="form" :rules="rules" :label-col="{ span: 5 }" :wrapper-col="{ span: 18 }">
        <a-form-model-item label="用户名" prop="username">
          <a-input v-model="form.username" :disabled="isEdit" />
        </a-form-model-item>
        <a-form-model-item label="密码" prop="password" v-if="!isEdit">
          <a-input-password v-model="form.password" />
        </a-form-model-item>
        <a-form-model-item label="姓名" prop="name">
          <a-input v-model="form.name" />
        </a-form-model-item>
        <a-form-model-item label="邮箱" prop="email">
          <a-input v-model="form.email" />
        </a-form-model-item>
        <a-form-model-item label="手机号" prop="phone">
          <a-input v-model="form.phone" />
        </a-form-model-item>
        <a-form-model-item label="状态" prop="status">
          <a-radio-group v-model="form.status">
            <a-radio :value="1">启用</a-radio>
            <a-radio :value="0">禁用</a-radio>
          </a-radio-group>
        </a-form-model-item>
      </a-form-model>
    </a-modal>

    <a-modal
      title="分配角色"
      :visible="roleModalVisible"
      :confirm-loading="roleModalLoading"
      @ok="handleRoleModalOk"
      @cancel="roleModalVisible = false"
    >
      <a-checkbox-group v-model="selectedRoleIds">
        <a-row>
          <a-col :span="24" v-for="role in roleList" :key="role.id" style="margin-bottom: 10px">
            <a-checkbox :value="role.id">{{ role.name }}</a-checkbox>
          </a-col>
        </a-row>
      </a-checkbox-group>
    </a-modal>
  </div>
</template>

<script>
import { getUserList, createUser, updateUser, deleteUser, assignUserRoles, resetUserPassword } from '@/api/user'
import { getRoleList } from '@/api/role'

const columns = [
  {
    title: 'ID',
    dataIndex: 'id',
    width: 80
  },
  {
    title: '用户名',
    dataIndex: 'username'
  },
  {
    title: '姓名',
    dataIndex: 'name'
  },
  {
    title: '邮箱',
    dataIndex: 'email'
  },
  {
    title: '手机号',
    dataIndex: 'phone'
  },
  {
    title: '状态',
    dataIndex: 'status',
    scopedSlots: { customRender: 'status' }
  },
  {
    title: '最后登录时间',
    dataIndex: 'last_login_at'
  },
  {
    title: '操作',
    key: 'action',
    scopedSlots: { customRender: 'action' }
  }
]

export default {
  name: 'User',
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
        name: ''
      },
      modalVisible: false,
      modalLoading: false,
      modalTitle: '',
      isEdit: false,
      form: {
        id: null,
        username: '',
        password: '',
        name: '',
        email: '',
        phone: '',
        status: 1
      },
      rules: {
        username: [{ required: true, message: '请输入用户名', trigger: 'blur' }],
        password: [{ required: true, message: '请输入密码', trigger: 'blur' }],
        name: [{ required: true, message: '请输入姓名', trigger: 'blur' }],
        email: [{ type: 'email', message: '请输入正确的邮箱', trigger: 'blur' }]
      },
      roleModalVisible: false,
      roleModalLoading: false,
      roleList: [],
      selectedRoleIds: [],
      currentUserId: null
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    fetchData() {
      this.loading = true
      const params = {
        ...this.queryParam,
        page: this.pagination.current,
        per_page: this.pagination.pageSize
      }
      getUserList(params).then(res => {
        this.dataSource = res.data
        this.pagination.total = res.total
        this.loading = false
      }).catch(() => {
        this.loading = false
      })
    },
    handleSearch() {
      this.pagination.current = 1
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        username: '',
        name: ''
      }
      this.pagination.current = 1
      this.fetchData()
    },
    handleTableChange(pagination) {
      this.pagination = pagination
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新建用户'
      this.isEdit = false
      this.form = {
        id: null,
        username: '',
        password: '',
        name: '',
        email: '',
        phone: '',
        status: 1
      }
      this.modalVisible = true
    },
    handleEdit(record) {
      this.modalTitle = '编辑用户'
      this.isEdit = true
      this.form = {
        id: record.id,
        username: record.username,
        password: '',
        name: record.name,
        email: record.email,
        phone: record.phone,
        status: record.status
      }
      this.modalVisible = true
    },
    handleModalOk() {
      this.$refs.form.validate(valid => {
        if (valid) {
          this.modalLoading = true
          if (this.isEdit) {
            updateUser(this.form.id, this.form).then(() => {
              this.$message.success('更新成功')
              this.modalVisible = false
              this.modalLoading = false
              this.fetchData()
            }).catch(() => {
              this.modalLoading = false
            })
          } else {
            createUser(this.form).then(() => {
              this.$message.success('创建成功')
              this.modalVisible = false
              this.modalLoading = false
              this.fetchData()
            }).catch(() => {
              this.modalLoading = false
            })
          }
        }
      })
    },
    handleModalCancel() {
      this.modalVisible = false
      this.$refs.form.resetFields()
    },
    handleDelete(id) {
      deleteUser(id).then(() => {
        this.$message.success('删除成功')
        this.fetchData()
      })
    },
    handleAssignRoles(record) {
      this.currentUserId = record.id
      this.selectedRoleIds = record.roles ? record.roles.map(r => r.id) : []
      getRoleList({ per_page: 100 }).then(res => {
        this.roleList = res.data
        this.roleModalVisible = true
      })
    },
    handleRoleModalOk() {
      this.roleModalLoading = true
      assignUserRoles(this.currentUserId, { role_ids: this.selectedRoleIds }).then(() => {
        this.$message.success('角色分配成功')
        this.roleModalVisible = false
        this.roleModalLoading = false
        this.fetchData()
      }).catch(() => {
        this.roleModalLoading = false
      })
    },
    handleResetPassword(record) {
      this.$prompt('请输入新密码', '重置密码', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        inputPattern: /^.{6,}$/,
        inputErrorMessage: '密码不能少于6位'
      }).then(({ value }) => {
        resetUserPassword(record.id, { password: value }).then(() => {
          this.$message.success('密码重置成功')
        })
      }).catch(() => {})
    }
  }
}
</script>

<style lang="less" scoped>
.user-container {
  padding: 20px;
}

.table-page-search-wrapper {
  margin-bottom: 20px;
}

.table-operator {
  margin-bottom: 16px;
}
</style>