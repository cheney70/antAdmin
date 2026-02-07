<template>
  <div class="menu-container">
    <a-card>
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="菜单标题">
                <a-input v-model="queryParam.title" placeholder="请输入菜单标题" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="状态">
                <a-select v-model="queryParam.status" placeholder="请选择状态" allow-clear>
                  <a-select-option :value="1">显示</a-select-option>
                  <a-select-option :value="0">隐藏</a-select-option>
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
        <a-button type="primary" icon="reload" @click="fetchData">刷新</a-button>
      </div>

      <a-table
        :columns="columns"
        :data-source="dataSource"
        :pagination="false"
        :loading="loading"
        row-key="id"
        :default-expand-all-rows="true"
      >
        <template slot="title" slot-scope="text, record">
          <span v-if="record.icon">
            <a-icon :type="record.icon" />
            {{ text }}
          </span>
          <span v-else>{{ text }}</span>
        </template>
        <template slot="type" slot-scope="text">
          <a-tag :color="getTypeColor(text)">
            {{ getTypeText(text) }}
          </a-tag>
        </template>
        <template slot="status" slot-scope="text">
          <a-tag :color="text === 1 ? 'green' : 'red'">
            {{ text === 1 ? '显示' : '隐藏' }}
          </a-tag>
        </template>
        <template slot="is_hidden" slot-scope="text">
          <a-tag :color="text ? 'red' : 'green'">
            {{ text ? '是' : '否' }}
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
      width="700px"
      @ok="handleModalOk"
      @cancel="handleModalCancel"
    >
      <a-form-model ref="form" :model="form" :rules="rules" :label-col="{ span: 5 }" :wrapper-col="{ span: 18 }">
        <a-form-model-item label="上级菜单" prop="parent_id">
          <a-tree-select
            v-model="form.parent_id"
            :tree-data="menuTree"
            placeholder="请选择上级菜单"
            allow-clear
            tree-default-expand-all
          />
        </a-form-model-item>
        <a-form-model-item label="菜单标题" prop="title">
          <a-input v-model="form.title" />
        </a-form-model-item>
        <a-form-model-item label="菜单名称" prop="name">
          <a-input v-model="form.name" :disabled="isEdit" />
        </a-form-model-item>
        <a-form-model-item label="菜单类型" prop="type">
          <a-radio-group v-model="form.type">
            <a-radio :value="1">目录</a-radio>
            <a-radio :value="2">菜单</a-radio>
            <a-radio :value="3">按钮</a-radio>
          </a-radio-group>
        </a-form-model-item>
        <a-form-model-item label="路由路径" prop="path" v-if="form.type !== 3">
          <a-input v-model="form.path" />
        </a-form-model-item>
        <a-form-model-item label="组件路径" prop="component" v-if="form.type === 2">
          <a-input v-model="form.component" />
        </a-form-model-item>
        <a-form-model-item label="菜单图标" prop="icon">
          <a-input v-model="form.icon" placeholder="例如: dashboard" />
        </a-form-model-item>
        <a-form-model-item label="排序" prop="sort">
          <a-input-number v-model="form.sort" :min="0" style="width: 100%" />
        </a-form-model-item>
        <a-form-model-item label="状态" prop="status">
          <a-radio-group v-model="form.status">
            <a-radio :value="1">显示</a-radio>
            <a-radio :value="0">隐藏</a-radio>
          </a-radio-group>
        </a-form-model-item>
        <a-form-model-item label="是否隐藏" prop="is_hidden">
          <a-switch v-model="form.is_hidden" />
        </a-form-model-item>
        <a-form-model-item label="是否缓存" prop="keep_alive" v-if="form.type === 2">
          <a-switch v-model="form.keep_alive" />
        </a-form-model-item>
      </a-form-model>
    </a-modal>
  </div>
</template>

<script>
import { getMenuList, createMenu, updateMenu, deleteMenu } from '@/api/menu'

const columns = [
  {
    title: '菜单标题',
    dataIndex: 'title',
    scopedSlots: { customRender: 'title' }
  },
  {
    title: '菜单名称',
    dataIndex: 'name'
  },
  {
    title: '类型',
    dataIndex: 'type',
    width: 80,
    scopedSlots: { customRender: 'type' }
  },
  {
    title: '路由路径',
    dataIndex: 'path'
  },
  {
    title: '组件路径',
    dataIndex: 'component'
  },
  {
    title: '排序',
    dataIndex: 'sort',
    width: 80
  },
  {
    title: '状态',
    dataIndex: 'status',
    width: 80,
    scopedSlots: { customRender: 'status' }
  },
  {
    title: '隐藏',
    dataIndex: 'is_hidden',
    width: 80,
    scopedSlots: { customRender: 'is_hidden' }
  },
  {
    title: '操作',
    key: 'action',
    width: 150,
    scopedSlots: { customRender: 'action' }
  }
]

export default {
  name: 'Menu',
  data() {
    return {
      columns,
      dataSource: [],
      loading: false,
      queryParam: {
        title: '',
        status: undefined
      },
      modalVisible: false,
      modalLoading: false,
      modalTitle: '',
      isEdit: false,
      form: {
        id: null,
        title: '',
        name: '',
        parent_id: 0,
        path: '',
        component: '',
        icon: '',
        type: 1,
        sort: 0,
        status: 1,
        is_hidden: false,
        keep_alive: false
      },
      rules: {
        title: [{ required: true, message: '请输入菜单标题', trigger: 'blur' }],
        name: [{ required: true, message: '请输入菜单名称', trigger: 'blur' }],
        type: [{ required: true, message: '请选择菜单类型', trigger: 'change' }]
      },
      menuTree: []
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    fetchData() {
      this.loading = true
      getMenuList(this.queryParam).then(res => {
        this.dataSource = res
        this.menuTree = this.buildMenuTree(res)
        this.loading = false
      }).catch(() => {
        this.loading = false
      })
    },
    handleSearch() {
      this.fetchData()
    },
    resetSearchForm() {
      this.queryParam = {
        title: '',
        status: undefined
      }
      this.fetchData()
    },
    handleAdd() {
      this.modalTitle = '新建菜单'
      this.isEdit = false
      this.form = {
        id: null,
        title: '',
        name: '',
        parent_id: 0,
        path: '',
        component: '',
        icon: '',
        type: 1,
        sort: 0,
        status: 1,
        is_hidden: false,
        keep_alive: false
      }
      this.modalVisible = true
    },
    handleEdit(record) {
      this.modalTitle = '编辑菜单'
      this.isEdit = true
      this.form = {
        id: record.id,
        title: record.title,
        name: record.name,
        parent_id: record.parent_id,
        path: record.path,
        component: record.component,
        icon: record.icon,
        type: record.type,
        sort: record.sort,
        status: record.status,
        is_hidden: record.is_hidden,
        keep_alive: record.keep_alive
      }
      this.modalVisible = true
    },
    handleModalOk() {
      this.$refs.form.validate(valid => {
        if (valid) {
          this.modalLoading = true
          if (this.isEdit) {
            updateMenu(this.form.id, this.form).then(() => {
              this.$message.success('更新成功')
              this.modalVisible = false
              this.modalLoading = false
              this.fetchData()
            }).catch(() => {
              this.modalLoading = false
            })
          } else {
            createMenu(this.form).then(() => {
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
      deleteMenu(id).then(() => {
        this.$message.success('删除成功')
        this.fetchData()
      })
    },
    buildMenuTree(menus) {
      const tree = [{ title: '根目录', value: 0, key: 0 }]
      const build = (items, parentId = 0) => {
        return items
          .filter(item => item.parent_id === parentId)
          .map(item => ({
            title: item.title,
            value: item.id,
            key: item.id,
            children: build(items, item.id)
          }))
      }
      tree[0].children = build(menus)
      return tree
    },
    getTypeText(type) {
      const map = { 1: '目录', 2: '菜单', 3: '按钮' }
      return map[type] || type
    },
    getTypeColor(type) {
      const map = { 1: 'blue', 2: 'green', 3: 'orange' }
      return map[type] || 'default'
    }
  }
}
</script>

<style lang="less" scoped>
.menu-container {
  padding: 20px;
}

.table-page-search-wrapper {
  margin-bottom: 20px;
}

.table-operator {
  margin-bottom: 16px;
}
</style>