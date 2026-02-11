<template>
  <div class="app-container">
    <a-card :bordered="false">
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="权限名称">
                <a-input v-model:value="queryParam.name" placeholder="请输入权限名称" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="权限编码">
                <a-input v-model:value="queryParam.code" placeholder="请输入权限编码" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="权限类型">
                <a-select v-model:value="queryParam.type" placeholder="请选择权限类型" allow-clear>
                  <a-select-option :value="1">菜单权限</a-select-option>
                  <a-select-option :value="2">操作权限</a-select-option>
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
          <template v-if="column.dataIndex === 'type'">
            <a-tag :color="record.type === 1 ? 'blue' : 'green'">
              {{ record.type === 1 ? '菜单权限' : '操作权限' }}
            </a-tag>
          </template>
          <template v-else-if="column.dataIndex === 'menu'">
            {{ record.menu ? record.menu.name : '-' }}
          </template>
          <template v-else-if="column.key === 'action'">
            <a @click="handleEdit(record)">编辑</a>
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
        <a-form-item label="权限名称" name="name">
          <a-input v-model:value="form.name" placeholder="请输入权限名称" />
        </a-form-item>
        <a-form-item label="权限编码" name="code">
          <a-input v-model:value="form.code" placeholder="请输入权限编码" :disabled="form.id" />
        </a-form-item>
        <a-form-item label="权限描述" name="description">
          <a-textarea v-model:value="form.description" placeholder="请输入权限描述" :rows="4" />
        </a-form-item>
        <a-form-item label="关联菜单" name="menu_id">
          <a-tree-select
            v-model:value="form.menu_id"
            :tree-data="menuTree"
            :field-names="{ children: 'children', title: 'name', key: 'id', value: 'id' }"
            placeholder="请选择关联菜单"
            allow-clear
            tree-default-expand-all
          />
        </a-form-item>
        <a-form-item label="权限类型" name="type">
          <a-radio-group v-model:value="form.type">
            <a-radio :value="1">菜单权限</a-radio>
            <a-radio :value="2">操作权限</a-radio>
          </a-radio-group>
        </a-form-item>
      </a-form>
    </a-modal>
  </div>
</template>

<script>
import { getList, create, update, remove } from '@/api/permission'
import { getTree as getMenuTree } from '@/api/menu'

export default {
  name: 'PermissionManagement',
  data() {
    return {
      queryParam: {
        name: '',
        code: '',
        type: undefined,
        page: 1,
        per_page: 15
      },
      columns: [
        { title: 'ID', dataIndex: 'id', width: 80 },
        { title: '权限名称', dataIndex: 'name', width: 150 },
        { title: '权限编码', dataIndex: 'code', width: 200 },
        { title: '权限描述', dataIndex: 'description', width: 200 },
        { title: '关联菜单', dataIndex: 'menu', width: 150, scopedSlots: { customRender: 'menu' } },
        { title: '权限类型', dataIndex: 'type', scopedSlots: { customRender: 'type' }, width: 120 },
        { title: '操作', key: 'action', scopedSlots: { customRender: 'action' }, width: 150, fixed: 'right' }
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
      modalTitle: '新增权限',
      modalLoading: false,
      form: {
        id: null,
        name: '',
        code: '',
        description: '',
        menu_id: undefined,
        type: 1
      },
      rules: {
        name: [{ required: true, message: '请输入权限名称', trigger: 'blur' }],
        code: [{ required: true, message: '请输入权限编码', trigger: 'blur' }],
        description: [{ required: true, message: '请输入权限描述', trigger: 'blur' }],
        type: [{ required: true, message: '请选择权限类型', trigger: 'change' }]
      },
      menuTree: []
    }
  },
  created() {
    this.fetchData()
    this.fetchMenuTree()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        const response = await getList(this.queryParam)
        this.dataSource = Array.isArray(response.data) ? response.data : []
        this.pagination.total = response.total || 0
      } catch (error) {
        console.error('获取权限列表失败:', error)
        this.dataSource = []
        this.pagination.total = 0
      } finally {
        this.loading = false
      }
    },
    async fetchMenuTree() {
      try {
        const response = await getMenuTree()
        this.menuTree = response
      } catch (error) {
        console.error('获取菜单树失败:', error)
      }
    },
    handleSearch() {
      this.queryParam.page = 1
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        name: '',
        code: '',
        type: undefined,
        page: 1,
        per_page: 15
      }
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新增权限'
      this.form = {
        id: null,
        name: '',
        code: '',
        description: '',
        menu_id: undefined,
        type: 1
      }
      this.modalVisible = true
    },
    handleEdit(record) {
      this.modalTitle = '编辑权限'
      this.form = {
        id: record.id,
        name: record.name,
        code: record.code,
        description: record.description,
        menu_id: record.menu_id,
        type: record.type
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
