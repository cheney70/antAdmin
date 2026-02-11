<template>
  <div class="login-container">
    <a-form
      ref="loginForm"
      :model="loginForm"
      :rules="loginRules"
      class="login-form"
      autocomplete="off"
    >
      <div class="title-container">
        <h3 class="title">Ant Admin 管理系统</h3>
      </div>

      <a-alert
        v-if="isLoginError"
        type="error"
        show-icon
        style="margin-bottom: 24px;"
        :message="errorMessage"
      />

      <a-form-item name="username">
        <a-input
          v-model:value="loginForm.username"
          size="large"
          type="text"
          placeholder="请输入用户名"
        >
          <template #prefix>
            <UserOutlined :style="{ color: 'rgba(0,0,0,.25)' }" />
          </template>
        </a-input>
      </a-form-item>

      <a-form-item name="password">
        <a-input-password
          v-model:value="loginForm.password"
          size="large"
          placeholder="请输入密码"
          @keyup.enter="handleLogin"
        >
          <template #prefix>
            <LockOutlined :style="{ color: 'rgba(0,0,0,.25)' }" />
          </template>
        </a-input-password>
      </a-form-item>

      <a-form-item>
        <a-button
          :loading="loading"
          type="primary"
          html-type="submit"
          size="large"
          block
          @click="handleLogin"
        >
          登录
        </a-button>
      </a-form-item>
    </a-form>
  </div>
</template>

<script>
import { UserOutlined, LockOutlined } from '@ant-design/icons-vue'
import { message } from 'ant-design-vue'

export default {
  name: 'LoginPage',
  components: {
    UserOutlined,
    LockOutlined
  },
  data() {
    return {
      loginForm: {
        username: '',
        password: ''
      },
      loginRules: {
        username: [
          { required: true, message: '请输入用户名', trigger: 'blur' }
        ],
        password: [
          { required: true, message: '请输入密码', trigger: 'blur' }
        ]
      },
      loading: false,
      isLoginError: false,
      errorMessage: '',
      redirect: undefined,
      otherQuery: {}
    }
  },
  watch: {
    $route: {
      handler: function(route) {
        this.redirect = route.query && route.query.redirect
        this.otherQuery = this.getOtherQuery(route.query)
      },
      immediate: true
    }
  },
  methods: {
    handleLogin(e) {
      if (e) {
        e.preventDefault()
      }
      
      this.isLoginError = false
      this.loading = true

      this.$refs.loginForm.validate().then(() => {
        this.$store.dispatch('user/login', this.loginForm)
          .then(() => {
            this.$router.push({ path: this.redirect || '/', query: this.otherQuery })
            this.loading = false
          })
          .catch(err => {
            this.requestFailed(err)
            this.loading = false
          })
      }).catch(err => {
        console.error('Validation error:', err)
        this.loading = false
        setTimeout(() => {
          this.loading = false
        }, 600)
      })
    },
    requestFailed(err) {
      this.isLoginError = true
      this.errorMessage = err.message || '登录失败，请检查用户名和密码'
      message.error(this.errorMessage)
    },
    loginSuccess() {
      this.$router.push({ path: this.redirect || '/', query: this.otherQuery })
    },
    getOtherQuery(query) {
      return Object.keys(query).reduce((acc, cur) => {
        if (cur !== 'redirect') {
          acc[cur] = query[cur]
        }
        return acc
      }, {})
    }
  }
}
</script>

<style lang="scss" scoped>
$bg: #283443;
$light_gray: #fff;
$cursor: #fff;

@supports (backdrop-filter: blur(10px)) {
  .login-container {
    background: rgba($bg, 0.8);
    backdrop-filter: blur(10px);
  }
}

.login-container {
  min-height: 100%;
  width: 100%;
  background-color: $bg;
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;

  .login-form {
    width: 520px;
    max-width: 100%;
    padding: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    backdrop-filter: blur(10px);
  }

  .title-container {
    position: relative;
    margin-bottom: 40px;

    .title {
      font-size: 26px;
      color: $light_gray;
      margin: 0px auto 40px auto;
      text-align: center;
      font-weight: bold;
    }
  }
}
</style>
