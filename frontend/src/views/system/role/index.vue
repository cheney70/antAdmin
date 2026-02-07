<template>
  <div class="role-container">
    <a-card>
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="角色名称">
                <a-input v-model="queryParam.name" placeholder="请输入角色名称" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="角色编码">
                <a-input v-model="queryParam.code" placeholder="请输入角色编码" />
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
          <a @click="handleAssignPermissions(record)">分配权限</a>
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
        <a-form-model-item label="角色名称" prop="name">
          <a-input v-model="form.name" />
        </a-form-model-item>
        <a-form-model-item label="角色编码" prop="code">
          <a-input v-model="form.code" :disabled="isEdit" />
        </a-form-model-item>
        <a-form-model-item label="描述" prop="description">
          <a-textarea v-model="form.description" :rows="3" />
        </a-form-model-item>
        <a-form-model-item label="排序" prop="sort">
          <a-input-number v-model="form.sort" :min="0" style="width: 100%" />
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
      title="分配权限"
      :visible="permissionModalVisible"
      :confirm-loading="permissionModalLoading"
      width="600px"
      @ok="handlePermissionModalOk"
      @cancel="permissionModalVisible = false"
    >
      <a-tree
        v-model="checkedPermissionKeys"
        checkable
        :tree-data="permissionTree"
        :default-expanded-keys="expandedKeys"
      />
    </a-modal>
  </div>
</template>

<script>
import { getRoleList, createRole, updateRole, deleteRole, assignRolePermissions } from '@/api/role'
import { getPermissionList } from '@/api/permission'

const columns = [
  {
    title: 'ID',
    dataIndex: 'id',
    width: 80
  },
  {
    title: '角色名称',
    dataIndex: 'name'
  },
  {
    title: '角色编码',
    dataIndex: 'code'
  },
  {
    title: '描述',
    dataIndex: 'description'
  },
  {
    title: '排序',
    dataIndex: 'sort'
  },
  {
    title: '状态',
    dataIndex: 'status',
    scopedSlots: { customRender: 'status' }
  },
  {
    title: '操作',
    key: 'action',
    scopedSlots: { customRender: 'action' }
  }
]

export default {
  name: 'Role',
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
        name: '',
        code: ''
      },
      modalVisible: false,
      modalLoading: false,
      modalTitle: '',
      isEdit: false,
      form: {
        id: null,
        name: '',
        code: '',
        description: '',
        sort: 0,
        status: 1
      },
      rules: {
        name: [{ required: true, message: '请输入角色名称', trigger: 'blur' }],
        code: [{ required: true, message: '请输入角色编码', trigger: 'blur' }]
      },
      permissionModalVisible: false,
      permissionModalLoading: false,
      permissionList: [],
      permissionTree: [],
      checkedPermissionKeys: [],
      expandedKeys: [],
      currentRoleId: null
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
      getRoleList(params).then(res => {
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
        name: '',
        code: ''
      }
      this.pagination.current = 1
      this.fetchData()
    },
    handleTableChange(pagination) {
      this.pagination = pagination
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新建角色'
      this.isEdit = false
      this.form = {
        id: null,
        name: '',
        code: '',
        description: '',
        sort: 0,
        status: 1
      }
      this.modalVisible = true
    },
    handleEdit(record) {
      this.modalTitle = '编辑角色'
      this.isEdit = true
      this.form = {
        id: record.id,
        name: record.name,
        code: record.code,
        description: record.description,
        sort: record.sort,
        status: record.status
      }
      this.modalVisible = true
    },
    handleModalOk() {
      this.$refs.form.validate(valid => {
        if (valid) {
          this.modalLoading = true
          if (this.isEdit) {
            updateRole(this.form.id, this.form).then(() => {
              this.$message.success('更新成功')
              this.modalVisible = false
              this.modalLoading = false
              this.fetchData()
            }).catch(() => {
              this.modalLoading = false
            })
          } else {
            createRole(this.form).then(() => {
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
      deleteRole(id).then(() => {
        this.$message.success('删除成功')
        this.fetchData()
      })
    },
    async handleAssignPermissions(record) {
      this.currentRoleId = record.id
      this.checkedPermissionKeys = record.permissions ? record.permissions.map(p => p.id) : []
      
      await getPermissionList({ per_page: 100 }).then(res => {
        this.permissionList = res.data
        this.permissionTree = this.buildPermissionTree(res.data)
        this.expandedKeys = this.getAllKeys(this.permissionTree)
        this.permissionModalVisible = true
      })
    },
    handlePermissionModalOk() {
      this.permissionModalLoading = true
      assignRolePermissions(this.currentRoleId, { permission_ids: this.checkedPermissionKeys }).then(() => {
        this.$message.success('权限分配成功')
        this.permissionModalVisible = false
        this.permissionModalLoading = false
        this.fetchData()
      }).catch(() => {
        this.permissionModalLoading = false
      })
    },
    buildPermissionTree(permissions) {
      const map = {}
      permissions.forEach(p => {
        map[p.id] = { ...p, title: p.name, key: p.id, children: [] }
      })
      
      const tree = []
      permissions.forEach(p => {
        if (p.menu_id && map[p.menu_id]) {
          map[p.menu_id].children.push(map[p.id])
        } else {
          tree.push(map[p.id])
        }
      })
      
      return tree
    },
    getAllKeys(tree) {
      const keys = []
      const traverse = nodes => {
        nodes.forEach(node => {
          keys.push(node.key)
          if (node.children && node.children.length > 0) {
            traverse(node.children)
          }
        })
      }
      traverse(tree)
      return keys
    }
  }
}
</script>

<style lang="less" scoped>
.role-container {
  padding: 20px;
}

.table-page-search-wrapper {
  margin-bottom: 20px;
}

.table-operator {
  margin-bottom: 16px;
}
</style>