<template>
  <div class="navbar">
    <hamburger
      id="hamburger-container"
      :is-active="sidebar.opened"
      class="hamburger-container"
      @toggleClick="toggleSideBar"
    />
    
    <breadcrumb id="breadcrumb-container" class="breadcrumb-container" />
    
    <div class="right-menu">
      <template v-if="device !== 'mobile'">
        <screenfull id="screenfull" class="right-menu-item hover-effect" />
      </template>
      
      <a-dropdown v-if="userInfo" class="avatar-container right-menu-item hover-effect" placement="bottomRight">
        <div class="avatar-wrapper">
          <a-avatar :size="32" :src="userInfo && userInfo.avatar">
            <template #icon v-if="!userInfo || !userInfo.avatar || userInfo.avatar === ''">
              <UserOutlined />
            </template>
          </a-avatar>
          <span class="user-name">{{ userInfo && userInfo.username }}</span>
        </div>
        <template #overlay>
          <a-menu>
            <a-menu-item key="profile" @click="goToProfile">
              <span>个人中心</span>
            </a-menu-item>
            <a-menu-divider />
            <a-menu-item key="logout" @click="handleLogout">
              <span>退出登录</span>
            </a-menu-item>
          </a-menu>
        </template>
      </a-dropdown>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { UserOutlined } from '@ant-design/icons-vue'
import Hamburger from './Hamburger'
import Breadcrumb from './Breadcrumb'
import Screenfull from './Screenfull'

export default {
  name: 'NavbarComponent',
  components: {
    Hamburger,
    Breadcrumb,
    Screenfull,
    UserOutlined
  },
  data() {
    return {
      avatarError: false
    }
  },
  computed: {
    ...mapGetters([
      'sidebar',
      'device',
      'userInfo'
    ])
  },
  methods: {
    toggleSideBar() {
      this.$store.dispatch('app/toggleSideBar')
    },
    goToProfile() {
      this.$router.push('/profile')
    },
    async handleLogout() {
      try {
        await this.$store.dispatch('user/logout')
        this.$message.success('退出登录成功')
        this.$router.push(`/login?redirect=${this.$route.fullPath}`)
      } catch (error) {
        console.error('退出登录失败:', error)
        this.$message.error('退出登录失败，请重试')
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.navbar {
  height: 50px;
  overflow: hidden;
  position: relative;
  background: #fff;
  box-shadow: 0 1px 4px rgba(0, 21, 41, 0.08);
  display: flex;
  align-items: center;
  padding: 0 20px;
  
  .hamburger-container {
    line-height: 46px;
    height: 100%;
    cursor: pointer;
    transition: background 0.3s;
    -webkit-tap-highlight-color: transparent;
    display: flex;
    align-items: center;
    
    &:hover {
      background: rgba(0, 0, 0, 0.025);
    }
  }
  
  .breadcrumb-container {
    flex: 1;
    margin-left: 10px;
  }
  
  .right-menu {
    height: 100%;
    line-height: 50px;
    display: flex;
    align-items: center;
    
    &:focus {
      outline: none;
    }
    
    .right-menu-item {
      display: flex;
      align-items: center;
      padding: 0 8px;
      height: 100%;
      font-size: 18px;
      color: #5a5e66;
      
      &.hover-effect {
        cursor: pointer;
        transition: background 0.3s;
        
        &:hover {
          background: rgba(0, 0, 0, 0.025);
        }
      }
    }
    
    .avatar-container {
      margin-right: 0;
      display: flex;
      align-items: center;
      height: 100%;
      
      .avatar-wrapper {
        display: flex;
        align-items: center;
        cursor: pointer;
        
        .user-name {
          margin-left: 8px;
          font-size: 14px;
          color: #5a5e66;
        }
        
        .el-icon-caret-bottom {
          cursor: pointer;
          position: absolute;
          right: -20px;
          top: 25px;
          font-size: 12px;
        }
      }
    }
  }
}
</style>
