<template>
  <div class="app-container">
    <a-card :bordered="false">
      <div class="table-page-search-wrapper">
        <a-form layout="inline">
          <a-row :gutter="48">
            <a-col :md="8" :sm="24">
              <a-form-item label="菜单标题">
                <a-input v-model:value="queryParam.title" placeholder="请输入菜单标题" />
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
              <a-form-item label="状态">
                <a-select v-model:value="queryParam.status" placeholder="请选择状态" allow-clear>
                  <a-select-option :value="1">显示</a-select-option>
                  <a-select-option :value="0">隐藏</a-select-option>
                </a-select>
              </a-form-item>
            </a-col>
            <a-col :md="8" :sm="24">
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
        :pagination="false"
        row-key="id"
        :default-expand-all-rows="true"
      >
        <template #bodyCell="{ column, record }">
          <template v-if="column.dataIndex === 'icon'">
            <component :is="record.icon" v-if="record && record.icon" />
          </template>
          <template v-else-if="column.dataIndex === 'type'">
            <a-tag :color="getTypeColor(record.type)">
              {{ getTypeText(record.type) }}
            </a-tag>
          </template>
          <template v-else-if="column.dataIndex === 'status'">
            <a-tag :color="record.status === 1 ? 'green' : 'red'">
              {{ record.status === 1 ? '显示' : '隐藏' }}
            </a-tag>
          </template>
          <template v-else-if="column.dataIndex === 'is_hidden'">
            <a-tag :color="record.is_hidden ? 'red' : 'green'">
              {{ record.is_hidden ? '隐藏' : '显示' }}
            </a-tag>
          </template>
          <template v-else-if="column.dataIndex === 'keep_alive'">
            <a-tag :color="record.keep_alive ? 'blue' : 'default'">
              {{ record.keep_alive ? '缓存' : '不缓存' }}
            </a-tag>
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
      width="600px"
    >
      <a-form
        ref="form"
        :model="form"
        :rules="rules"
        :label-col="{ span: 5 }"
        :wrapper-col="{ span: 18 }"
      >
        <a-form-item label="菜单标题" name="title">
          <a-input v-model:value="form.title" placeholder="请输入菜单标题" />
        </a-form-item>
        <a-form-item label="菜单名称" name="name">
          <a-input v-model:value="form.name" placeholder="请输入菜单名称（唯一标识）" :disabled="form.id" />
        </a-form-item>
        <a-form-item label="父级菜单" name="parent_id">
          <a-tree-select
            v-model:value="form.parent_id"
            :tree-data="menuTree"
            :field-names="{ children: 'children', title: 'title', key: 'id', value: 'id' }"
            placeholder="请选择父级菜单"
            allow-clear
            tree-default-expand-all
          />
        </a-form-item>
        <a-form-item label="路由路径" name="path">
          <a-input v-model:value="form.path" placeholder="请输入路由路径" />
        </a-form-item>
        <a-form-item label="组件路径" name="component">
          <a-input v-model:value="form.component" placeholder="请输入组件路径" />
        </a-form-item>
        <a-form-item label="菜单图标" name="icon">
          <a-input v-model:value="form.icon" placeholder="请选择图标" readonly @click="showIconPicker = true">
            <template #prefix>
              <component :is="form.icon || 'SettingOutlined'" />
            </template>
          </a-input>
        </a-form-item>
        <a-form-item label="菜单类型" name="type">
          <a-radio-group v-model:value="form.type">
            <a-radio :value="1">目录</a-radio>
            <a-radio :value="2">菜单</a-radio>
            <a-radio :value="3">按钮</a-radio>
          </a-radio-group>
        </a-form-item>
        <a-form-item label="排序" name="sort">
          <a-input-number v-model:value="form.sort" :min="0" style="width: 100%" />
        </a-form-item>
        <a-form-item label="状态" name="status">
          <a-radio-group v-model:value="form.status">
            <a-radio :value="1">显示</a-radio>
            <a-radio :value="0">隐藏</a-radio>
          </a-radio-group>
        </a-form-item>
        <a-form-item label="是否隐藏" name="is_hidden">
          <a-radio-group v-model:value="form.is_hidden">
            <a-radio :value="false">显示</a-radio>
            <a-radio :value="true">隐藏</a-radio>
          </a-radio-group>
        </a-form-item>
        <a-form-item label="是否缓存" name="keep_alive">
          <a-radio-group v-model:value="form.keep_alive">
            <a-radio :value="true">缓存</a-radio>
            <a-radio :value="false">不缓存</a-radio>
          </a-radio-group>
        </a-form-item>
      </a-form>
    </a-modal>

    <a-modal
      v-model:visible="showIconPicker"
      title="选择图标"
      :footer="null"
      width="600px"
    >
      <div class="icon-picker">
        <div
          v-for="icon in iconList"
          :key="icon"
          class="icon-item"
          :class="{ 'selected': form.icon === icon }"
          @click="selectIcon(icon)"
        >
          <component :is="icon" />
          <span>{{ icon }}</span>
        </div>
      </div>
    </a-modal>
  </div>
</template>

<script>
import { getList, create, update, remove, getTree } from '@/api/menu'
import * as icons from '@ant-design/icons-vue'

export default {
  name: 'MenuManagement',
  components: {
    ...icons
  },
  data() {
    return {
      queryParam: {
        title: '',
        status: undefined
      },
      columns: [
        { title: 'ID', dataIndex: 'id', width: 80 },
        { title: '菜单标题', dataIndex: 'title', width: 150 },
        { title: '菜单名称', dataIndex: 'name', width: 150 },
        { title: '路由路径', dataIndex: 'path', width: 200 },
        { title: '组件路径', dataIndex: 'component', width: 200 },
        { title: '菜单图标', dataIndex: 'icon', scopedSlots: { customRender: 'icon' }, width: 100 },
        { title: '菜单类型', dataIndex: 'type', scopedSlots: { customRender: 'type' }, width: 100 },
        { title: '排序', dataIndex: 'sort', width: 80 },
        { title: '状态', dataIndex: 'status', scopedSlots: { customRender: 'status' }, width: 80 },
        { title: '是否隐藏', dataIndex: 'is_hidden', scopedSlots: { customRender: 'is_hidden' }, width: 100 },
        { title: '是否缓存', dataIndex: 'keep_alive', scopedSlots: { customRender: 'keep_alive' }, width: 100 },
        { title: '操作', key: 'action', scopedSlots: { customRender: 'action' }, width: 150, fixed: 'right' }
      ],
      dataSource: [],
      loading: false,
      modalVisible: false,
      modalTitle: '新增菜单',
      modalLoading: false,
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
        keep_alive: true
      },
      rules: {
        title: [{ required: true, message: '请输入菜单标题', trigger: 'blur' }],
        name: [{ required: true, message: '请输入菜单名称', trigger: 'blur' }],
        type: [{ required: true, message: '请选择菜单类型', trigger: 'change' }]
      },
      menuTree: [],
      showIconPicker: false,
      iconList: [
        'HomeOutlined', 'DashboardOutlined', 'UserOutlined', 'TeamOutlined',
        'SettingOutlined', 'FileTextOutlined', 'ReadOutlined', 'UnorderedListOutlined',
        'EditOutlined', 'DeleteOutlined', 'PlusOutlined', 'MinusOutlined',
        'CheckOutlined', 'CloseOutlined', 'SearchOutlined', 'FilterOutlined',
        'ReloadOutlined', 'DownloadOutlined', 'UploadOutlined', 'ExportOutlined',
        'ImportOutlined', 'ShareAltOutlined', 'LinkOutlined', 'DisconnectOutlined',
        'EyeOutlined', 'EyeInvisibleOutlined', 'LockOutlined', 'UnlockOutlined',
        'SafetyOutlined', 'SecurityScanOutlined', 'KeyOutlined', 'AuditOutlined',
        'CalendarOutlined', 'ClockCircleOutlined', 'HistoryOutlined', 'FieldTimeOutlined',
        'MailOutlined', 'PhoneOutlined', 'MessageOutlined', 'NotificationOutlined',
        'BellOutlined', 'SoundOutlined', 'AudioOutlined', 'VideoCameraOutlined',
        'CameraOutlined', 'PictureOutlined', 'FileImageOutlined', 'FilePdfOutlined',
        'FileExcelOutlined', 'FileWordOutlined', 'FileZipOutlined', 'FolderOutlined',
        'FolderOpenOutlined', 'CloudUploadOutlined', 'CloudDownloadOutlined', 'CloudServerOutlined',
        'DatabaseOutlined', 'ServerOutlined', 'ApiOutlined', 'CodeOutlined',
        'FunctionOutlined', 'BlockOutlined', 'WarningOutlined', 'InfoCircleOutlined',
        'QuestionCircleOutlined', 'ExclamationCircleOutlined', 'CloseCircleOutlined', 'CheckCircleOutlined',
        'StarOutlined', 'HeartOutlined', 'LikeOutlined', 'DislikeOutlined',
        'UpOutlined', 'DownOutlined', 'LeftOutlined', 'RightOutlined',
        'VerticalAlignTopOutlined', 'VerticalAlignBottomOutlined', 'AlignLeftOutlined', 'AlignCenterOutlined',
        'AlignRightOutlined', 'BoldOutlined', 'ItalicOutlined', 'UnderlineOutlined',
        'OrderedListOutlined', 'UnorderedListOutlined', 'BarsOutlined', 'MenuOutlined',
        'AppstoreOutlined', 'BarsOutlined', 'MenuUnfoldOutlined', 'MenuFoldOutlined',
        'MenuOutlined', 'MoreOutlined', 'EllipsisOutlined', 'DotChartOutlined',
        'LineChartOutlined', 'AreaChartOutlined', 'PieChartOutlined', 'BarChartOutlined'
      ]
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
        this.dataSource = Array.isArray(response) ? response : []
      } catch (error) {
        console.error('获取菜单列表失败:', error)
        this.dataSource = []
      } finally {
        this.loading = false
      }
    },
    async fetchMenuTree() {
      try {
        const response = await getTree()
        this.menuTree = [{ id: 0, title: '顶级菜单', children: response }]
      } catch (error) {
        console.error('获取菜单树失败:', error)
      }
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
      this.modalTitle = '新增菜单'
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
        keep_alive: true
      }
      this.modalVisible = true
    },
    handleEdit(record) {
      this.modalTitle = '编辑菜单'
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
    async handleModalOk() {
      try {
        await this.$refs.form.validate()
        
        const submitData = {
          title: this.form.title || '',
          name: this.form.name || '',
          parent_id: this.form.parent_id || 0,
          path: this.form.path || '',
          component: this.form.component || '',
          icon: this.form.icon || '',
          type: this.form.type || 1,
          sort: this.form.sort || 0,
          status: this.form.status !== undefined ? this.form.status : 1,
          is_hidden: this.form.is_hidden !== undefined ? this.form.is_hidden : false,
          keep_alive: this.form.keep_alive !== undefined ? this.form.keep_alive : false
        }
        
        this.modalLoading = true
        try {
          if (this.form.id) {
            await update(this.form.id, submitData)
            this.$message.success('更新成功')
          } else {
            await create(submitData)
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
    selectIcon(icon) {
      this.form.icon = icon
      this.showIconPicker = false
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
      } catch (error) {
        console.error('删除失败:', error)
      }
    },
    getTypeText(type) {
      const typeMap = {
        1: '目录',
        2: '菜单',
        3: '按钮'
      }
      return typeMap[type] || '-'
    },
    getTypeColor(type) {
      const colorMap = {
        1: 'blue',
        2: 'green',
        3: 'orange'
      }
      return colorMap[type] || 'default'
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

.icon-picker {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 12px;
  max-height: 400px;
  overflow-y: auto;
  padding: 10px;

  .icon-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 16px;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 24px;

    &:hover {
      border-color: #1890ff;
      background-color: #e6f7ff;
    }

    &.selected {
      border-color: #1890ff;
      background-color: #1890ff;
      color: white;
    }

    span {
      margin-top: 8px;
      font-size: 12px;
      text-align: center;
      word-break: break-all;
    }
  }
}
</style>
