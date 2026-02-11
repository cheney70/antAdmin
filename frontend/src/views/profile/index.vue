<template>
  <div class="app-container">
    <a-card :bordered="false" title="个人中心">
      <div class="profile-content">
        <div class="form-section">
          <a-form
            ref="form"
            :model="form"
            :rules="rules"
            :label-col="{ span: 4 }"
            :wrapper-col="{ span: 16 }"
          >
            <a-form-item label="用户名">
              <a-input v-model:value="form.username" disabled />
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
            <a-form-item label="状态">
              <a-tag :color="form.status === 1 ? 'green' : 'red'">
                {{ form.status === 1 ? '启用' : '禁用' }}
              </a-tag>
            </a-form-item>
            <a-form-item :wrapper-col="{ span: 16, offset: 4 }">
              <a-button type="primary" :loading="loading" @click="handleSubmit">
                保存
              </a-button>
              <a-button style="margin-left: 10px" @click="showPasswordModal = true">
                修改密码
              </a-button>
            </a-form-item>
          </a-form>
        </div>
        <div class="avatar-section">
          <div class="avatar-wrapper">
            <img v-if="form.avatar" :src="form.avatar" alt="avatar" class="avatar-preview" />
            <div v-else class="avatar-placeholder">
              <UserOutlined class="avatar-icon" />
            </div>
          </div>
          <a-upload
            name="file"
            :show-upload-list="false"
            :before-upload="beforeUpload"
            :custom-request="customUpload"
          >
            <a-button type="primary" :loading="uploading">
              {{ uploading ? '上传中...' : '更换头像' }}
            </a-button>
          </a-upload>
        </div>
      </div>
    </a-card>

    <a-modal
      v-model:visible="showPasswordModal"
      title="修改密码"
      :confirm-loading="passwordLoading"
      @ok="handlePasswordOk"
      @cancel="showPasswordModal = false"
    >
      <a-form
        ref="passwordForm"
        :model="passwordForm"
        :rules="passwordRules"
        :label-col="{ span: 6 }"
        :wrapper-col="{ span: 16 }"
      >
        <a-form-item label="旧密码" name="old_password">
          <a-input-password v-model:value="passwordForm.old_password" placeholder="请输入旧密码" />
        </a-form-item>
        <a-form-item label="新密码" name="new_password">
          <a-input-password v-model:value="passwordForm.new_password" placeholder="请输入新密码（至少6位）" />
        </a-form-item>
        <a-form-item label="确认密码" name="new_password_confirmation">
          <a-input-password v-model:value="passwordForm.new_password_confirmation" placeholder="请再次输入新密码" />
        </a-form-item>
      </a-form>
    </a-modal>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { updateProfile, changePassword } from '@/api/auth'
import { upload } from '@/api/upload'

export default {
  name: 'Profile',
  data() {
    return {
      loading: false,
      passwordLoading: false,
      uploading: false,
      showPasswordModal: false,
      form: {
        username: '',
        name: '',
        email: '',
        phone: '',
        avatar: '',
        status: 1
      },
      passwordForm: {
        old_password: '',
        new_password: '',
        new_password_confirmation: ''
      },
      rules: {
        name: [{ required: true, message: '请输入姓名', trigger: 'blur' }],
        email: [{ type: 'email', message: '请输入正确的邮箱', trigger: 'blur' }]
      },
      passwordRules: {
        old_password: [{ required: true, message: '请输入旧密码', trigger: 'blur' }],
        new_password: [
          { required: true, message: '请输入新密码', trigger: 'blur' },
          { min: 6, message: '密码至少6位', trigger: 'blur' }
        ],
        new_password_confirmation: [
          { required: true, message: '请确认新密码', trigger: 'blur' },
          { validator: this.validatePasswordConfirm, trigger: 'blur' }
        ]
      }
    }
  },
  computed: {
    ...mapGetters([
      'userInfo'
    ])
  },
  created() {
    this.initForm()
  },
  methods: {
    initForm() {
      if (this.userInfo) {
        this.form = {
          username: this.userInfo.username,
          name: this.userInfo.name,
          email: this.userInfo.email || '',
          phone: this.userInfo.phone || '',
          avatar: this.userInfo.avatar || '',
          status: this.userInfo.status
        }
      }
    },
    async handleSubmit() {
      try {
        await this.$refs.form.validate()
        this.loading = true
        try {
          await updateProfile({
            name: this.form.name,
            email: this.form.email,
            phone: this.form.phone,
            avatar: this.form.avatar
          })
          this.$message.success('更新成功')
          await this.$store.dispatch('user/getInfo')
        } catch (error) {
          console.error('更新失败:', error)
        } finally {
          this.loading = false
        }
      } catch (error) {
        console.error('表单验证失败:', error)
      }
    },
    async handlePasswordOk() {
      try {
        await this.$refs.passwordForm.validate()
        this.passwordLoading = true
        try {
          await changePassword({
            old_password: this.passwordForm.old_password,
            new_password: this.passwordForm.new_password,
            new_password_confirmation: this.passwordForm.new_password_confirmation
          })
          this.$message.success('密码修改成功')
          this.showPasswordModal = false
          this.passwordForm = {
            old_password: '',
            new_password: '',
            new_password_confirmation: ''
          }
        } catch (error) {
          console.error('密码修改失败:', error)
        } finally {
          this.passwordLoading = false
        }
      } catch (error) {
        console.error('表单验证失败:', error)
      }
    },
    validatePasswordConfirm(rule, value, callback) {
      if (value && value !== this.passwordForm.new_password) {
        callback(new Error('两次输入的密码不一致'))
      } else {
        callback()
      }
    },
    beforeUpload(file) {
      const isJpgOrPng = file.type === 'image/jpeg' || file.type === 'image/png' || file.type === 'image/gif'
      const isLt2M = file.size / 1024 / 1024 < 2
      if (!isJpgOrPng) {
        this.$message.error('只能上传 JPG/PNG/GIF 格式的图片!')
        return false
      }
      if (!isLt2M) {
        this.$message.error('图片大小不能超过 2MB!')
        return false
      }
      return true
    },
    async customUpload(options) {
      const { file, onSuccess, onError, onProgress } = options
      this.uploading = true
      try {
        const formData = new FormData()
        formData.append('file', file)
        const response = await upload(formData, {
          onUploadProgress: (progressEvent) => {
            if (onProgress) {
              const percent = Math.floor((progressEvent.loaded / progressEvent.total) * 100)
              onProgress({ percent })
            }
          }
        })
        this.form.avatar = response.url
        this.$message.success('头像上传成功')
        onSuccess(response)
      } catch (error) {
        console.error('头像上传失败:', error)
        onError(error)
      } finally {
        this.uploading = false
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.app-container {
  padding: 20px;
}

.profile-content {
  display: flex;
  gap: 24px;
}

.form-section {
  flex: 1;
  max-width: 60%;
}

.avatar-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: #fafafa;
  border-radius: 4px;
  min-height: 400px;
  overflow: hidden;
  flex: 0 0 auto;
}

.avatar-wrapper {
  width: 150px;
  height: 150px;
  margin-bottom: 20px;
  border-radius: 50%;
  overflow: hidden;
  border: 3px solid #1890ff;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-sizing: border-box;
}

.avatar-preview {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.avatar-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f0f0f0;
}

.avatar-icon {
  font-size: 60px;
  color: #999;
}
</style>
