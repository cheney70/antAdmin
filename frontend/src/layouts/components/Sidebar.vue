<template>
  <div class="scrollbar-wrapper">
    <a-menu
      :selectedKeys="selectedKeys"
      :openKeys="openKeys"
      @openChange="handleOpenChange"
      :inline-collapsed="isCollapse"
      mode="inline"
      theme="dark"
      @select="handleSelect"
      :expand-icon="null"
    >
      <template v-for="route in sidebarRoutes" :key="route.path">
        <menu-item :item="route" :base-path="getBasePath(route)" />
      </template>
    </a-menu>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import MenuItem from './MenuItem'

export default {
  name: 'SidebarComponent',
  components: { MenuItem },
  data() {
    return {
      selectedKeys: [],
      openKeys: []
    }
  },
  computed: {
    ...mapGetters([
      'sidebar',
      'routes'
    ]),
    activeMenu() {
      const route = this.$route
      const { meta, path } = route
      if (meta.activeMenu) {
        return meta.activeMenu
      }
      return path
    },
    isCollapse() {
      return !this.sidebar.opened
    },
    sidebarRoutes() {
      const constantRoutes = this.routes.filter(route => route.path === '/' && route.children)
      const constantChildren = constantRoutes.length > 0 
        ? constantRoutes[0].children.filter(child => 
            child.meta && 
            child.meta.title && 
            !child.meta.hidden
          ).map(child => ({
            ...child,
            _isConstant: true
          })) 
        : []
      
      const dynamicRoutes = this.routes.filter(route => 
        route.path !== '/' && 
        route.meta && 
        route.meta.title && 
        !route.meta.hidden
      )
      
      return [...constantChildren, ...dynamicRoutes]
    }
  },
  mounted() {
    this.selectedKeys = [this.activeMenu]
  },
  watch: {
    activeMenu(val) {
      this.selectedKeys = [val]
    }
  },
  methods: {
    handleSelect({ key }) {
      this.selectedKeys = [key]
      
      if (key && key !== this.$route.path) {
        this.$router.push(key).catch(err => {
          console.error('Navigation error:', err)
        })
      }
    },
    handleOpenChange(openKeys) {
      this.openKeys = openKeys
    },
    getBasePath(route) {
      if (route._isConstant) {
        return '/'
      }
      
      if (!route.path) {
        return '/'
      }
      
      if (route.path.startsWith('/')) {
        return route.path
      }
      
      return '/'
    }
  }
}
</script>

<style lang="scss">
.scrollbar-wrapper {
  overflow-x: hidden;
  overflow-y: auto;
  height: 100%;
}

.ant-menu {
  border: none;
  height: 100%;
  width: 100%;
}

.ant-menu-item {
  display: flex;
  align-items: center;
  margin: 0;
  height: 50px;
  line-height: 50px;
}

.ant-menu-item .anticon {
  min-width: 16px;
  margin-right: 10px;
  font-size: 16px;
}

.ant-menu-submenu-title {
  display: flex;
  align-items: center;
  margin: 0;
  height: 50px;
  line-height: 50px;
}

.ant-menu-submenu-title .anticon {
  min-width: 16px;
  margin-right: 10px;
  font-size: 16px;
}

.ant-menu-item,
.ant-menu-submenu-title {
  padding-left: 20px !important;
}
</style>
