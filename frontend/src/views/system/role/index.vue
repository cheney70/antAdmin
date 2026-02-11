<template>
  <div class="app-container">
    <a-card :bordered="false">
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="角色名称">
                <a-input v-model:value="queryParam.name" placeholder="请输入角色名称" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="角色编码">
                <a-input v-model:value="queryParam.code" placeholder="请输入角色编码" />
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
        :data-source="dataSource"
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
          <template v-else-if="column.key === 'action'">
            <a @click="handleEdit(record)">编辑</a>
            <a-divider type="vertical" />
            <a @click="handleAssignPermissions(record)">分配权限</a>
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
        <a-form-item label="角色名称" name="name">
          <a-input v-model:value="form.name" placeholder="请输入角色名称" />
        </a-form-item>
        <a-form-item label="角色编码" name="code">
          <a-input v-model:value="form.code" placeholder="请输入角色编码" :disabled="form.id" />
        </a-form-item>
        <a-form-item label="角色描述" name="description">
          <a-textarea v-model:value="form.description" placeholder="请输入角色描述" :rows="4" />
        </a-form-item>
        <a-form-item label="排序" name="sort">
          <a-input-number v-model:value="form.sort" :min="0" style="width: 100%" />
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
      title="分配权限"
      :visible="permissionModalVisible"
      :confirm-loading="permissionModalLoading"
      @ok="handlePermissionModalOk"
      @cancel="handlePermissionModalCancel"
      width="600px"
    >
      <a-tree
        v-model:checkedKeys="selectedPermissions"
        checkable
        :tree-data="permissionTree"
        :field-names="{ children: 'children', title: 'name', key: 'id' }"
        :default-expanded-keys="expandedKeys"
        @expand="onExpand"
      />
    </a-modal>
  </div>
</template>

<script>
import { getList, create, update, remove, assignPermissions } from '@/api/role'
import { getList as getPermissionList } from '@/api/permission'

export default {
  name: 'RoleManagement',
  data() {
    return {
      queryParam: {
        name: '',
        code: '',
        status: undefined,
        page: 1,
        per_page: 15
      },
      columns: [
        { title: 'ID', dataIndex: 'id', width: 80 },
        { title: '角色名称', dataIndex: 'name', width: 120 },
        { title: '角色编码', dataIndex: 'code', width: 150 },
        { title: '角色描述', dataIndex: 'description', width: 200 },
        { title: '排序', dataIndex: 'sort', width: 80 },
        { title: '状态', dataIndex: 'status', scopedSlots: { customRender: 'status' }, width: 80 },
        { title: '操作', key: 'action', scopedSlots: { customRender: 'action' }, width: 200, fixed: 'right' }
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
      modalTitle: '新增角色',
      modalLoading: false,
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
        code: [{ required: true, message: '请输入角色编码', trigger: 'blur' }],
        description: [{ required: true, message: '请输入角色描述', trigger: 'blur' }]
      },
      permissionModalVisible: false,
      permissionModalLoading: false,
      selectedPermissions: [],
      permissionTree: [],
      expandedKeys: [],
      currentRoleId: null
    }
  },
  created() {
    this.fetchData()
    this.fetchPermissionTree()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        const response = await getList(this.queryParam)
        this.dataSource = Array.isArray(response.data) ? response.data : []
        this.pagination.total = response.total || 0
      } catch (error) {
        console.error('获取角色列表失败:', error)
        this.dataSource = []
        this.pagination.total = 0
      } finally {
        this.loading = false
      }
    },
    async fetchPermissionTree() {
      try {
        const response = await getPermissionList()
        this.permissionTree = this.buildTree(response.data)
      } catch (error) {
        console.error('获取权限树失败:', error)
      }
    },
    buildTree(data) {
      const map = {}
      const roots = []
      
      data.forEach(item => {
        map[item.id] = { ...item, children: [] }
      })
      
      data.forEach(item => {
        if (item.parent_id && map[item.parent_id]) {
          map[item.parent_id].children.push(map[item.id])
        } else {
          roots.push(map[item.id])
        }
      })
      
      return roots
    },
    handleSearch() {
      this.queryParam.page = 1
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        name: '',
        code: '',
        status: undefined,
        page: 1,
        per_page: 15
      }
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新增角色'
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
    handleAssignPermissions(record) {
      this.currentRoleId = record.id
      this.selectedPermissions = record.permissions ? record.permissions.map(p => p.id) : []
      this.permissionModalVisible = true
    },
    async handlePermissionModalOk() {
      this.permissionModalLoading = true
      try {
        await assignPermissions(this.currentRoleId, { permission_ids: this.selectedPermissions })
        this.$message.success('分配权限成功')
        this.permissionModalVisible = false
        this.fetchData()
      } catch (error) {
        console.error('分配权限失败:', error)
      } finally {
        this.permissionModalLoading = false
      }
    },
    handlePermissionModalCancel() {
      this.permissionModalVisible = false
    },
    onExpand(expandedKeys) {
      this.expandedKeys = expandedKeys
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
