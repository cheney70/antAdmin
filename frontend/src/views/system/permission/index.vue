<template>
  <div class="permission-container">
    <a-card>
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="权限名称">
                <a-input v-model="queryParam.name" placeholder="请输入权限名称" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="权限编码">
                <a-input v-model="queryParam.code" placeholder="请输入权限编码" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="类型">
                <a-select v-model="queryParam.type" placeholder="请选择类型" allow-clear>
                  <a-select-option :value="1">菜单权限</a-select-option>
                  <a-select-option :value="2">操作权限</a-select-option>
                </a-select>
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
        <template slot="type" slot-scope="text">
          <a-tag :color="text === 1 ? 'blue' : 'green'">
            {{ text === 1 ? '菜单权限' : '操作权限' }}
          </a-tag>
        </template>
        <template slot="action" slot-scope="text, record">
          <a @click="handleEdit(record)">编辑</a>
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
        <a-form-model-item label="权限名称" prop="name">
          <a-input v-model="form.name" />
        </a-form-model-item>
        <a-form-model-item label="权限编码" prop="code">
          <a-input v-model="form.code" :disabled="isEdit" />
        </a-form-model-item>
        <a-form-model-item label="描述" prop="description">
          <a-textarea v-model="form.description" :rows="3" />
        </a-form-model-item>
        <a-form-model-item label="关联菜单" prop="menu_id">
          <a-select v-model="form.menu_id" placeholder="请选择关联菜单" allow-clear>
            <a-select-option v-for="menu in menuList" :key="menu.id" :value="menu.id">
              {{ menu.title }}
            </a-select-option>
          </a-select>
        </a-form-model-item>
        <a-form-model-item label="类型" prop="type">
          <a-radio-group v-model="form.type">
            <a-radio :value="1">菜单权限</a-radio>
            <a-radio :value="2">操作权限</a-radio>
          </a-radio-group>
        </a-form-model-item>
      </a-form-model>
    </a-modal>
  </div>
</template>

<script>
import { getPermissionList, createPermission, updatePermission, deletePermission } from '@/api/permission'
import { getMenuList } from '@/api/menu'

const columns = [
  {
    title: 'ID',
    dataIndex: 'id',
    width: 80
  },
  {
    title: '权限名称',
    dataIndex: 'name'
  },
  {
    title: '权限编码',
    dataIndex: 'code'
  },
  {
    title: '描述',
    dataIndex: 'description'
  },
  {
    title: '关联菜单',
    dataIndex: 'menu.title'
  },
  {
    title: '类型',
    dataIndex: 'type',
    width: 120,
    scopedSlots: { customRender: 'type' }
  },
  {
    title: '操作',
    key: 'action',
    width: 150,
    scopedSlots: { customRender: 'action' }
  }
]

export default {
  name: 'Permission',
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
        code: '',
        type: undefined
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
        menu_id: undefined,
        type: 1
      },
      rules: {
        name: [{ required: true, message: '请输入权限名称', trigger: 'blur' }],
        code: [{ required: true, message: '请输入权限编码', trigger: 'blur' }],
        type: [{ required: true, message: '请选择类型', trigger: 'change' }]
      },
      menuList: []
    }
  },
  created() {
    this.fetchData()
    this.fetchMenuList()
  },
  methods: {
    fetchData() {
      this.loading = true
      const params = {
        ...this.queryParam,
        page: this.pagination.current,
        per_page: this.pagination.pageSize
      }
      getPermissionList(params).then(res => {
        this.dataSource = res.data
        this.pagination.total = res.total
        this.loading = false
      }).catch(() => {
        this.loading = false
      })
    },
    fetchMenuList() {
      getMenuList({ per_page: 100 }).then(res => {
        this.menuList = res
      })
    },
    handleSearch() {
      this.pagination.current = 1
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        name: '',
        code: '',
        type: undefined
      }
      this.pagination.current = 1
      this.fetchData()
    },
    handleTableChange(pagination) {
      this.pagination = pagination
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新建权限'
      this.isEdit = false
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
      this.isEdit = true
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
    handleModalOk() {
      this.$refs.form.validate(valid => {
        if (valid) {
          this.modalLoading = true
          if (this.isEdit) {
            updatePermission(this.form.id, this.form).then(() => {
              this.$message.success('更新成功')
              this.modalVisible = false
              this.modalLoading = false
              this.fetchData()
            }).catch(() => {
              this.modalLoading = false
            })
          } else {
            createPermission(this.form).then(() => {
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
      deletePermission(id).then(() => {
        this.$message.success('删除成功')
        this.fetchData()
      })
    }
  }
}
</script>

<style lang="less" scoped>
.permission-container {
  padding: 20px;
}

.table-page-search-wrapper {
  margin-bottom: 20px;
}

.table-operator {
  margin-bottom: 16px;
}
</style>