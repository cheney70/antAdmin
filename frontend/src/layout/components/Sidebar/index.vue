<template>
  <div :class="{'has-logo':showLogo}">
    <logo v-if="showLogo" :collapse="isCollapse" />
    <a-menu
      mode="inline"
      :default-selected-keys="selectedKeys"
      :open-keys.sync="openKeys"
      theme="dark"
      :inline-collapsed="isCollapse"
    >
      <sidebar-item
        v-for="route in routes"
        :key="route.path"
        :item="route"
        :base-path="route.path"
      />
    </a-menu>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import Logo from './Logo'
import SidebarItem from './SidebarItem'
import { constantRoutes } from '@/router'

export default {
  name: 'Sidebar',
  components: { SidebarItem, Logo },
  computed: {
    ...mapGetters([
      'sidebar'
    ]),
    routes() {
      return constantRoutes
    },
    isCollapse() {
      return !this.sidebar.opened
    },
    showLogo() {
      return true
    },
    selectedKeys() {
      return [this.$route.path]
    },
    openKeys() {
      const path = this.$route.path
      const openKeys = []
      const routes = this.routes
      const findParent = (routes, path, keys) => {
        for (const route of routes) {
          if (route.path === path) {
            return true
          }
          if (route.children) {
            if (findParent(route.children, path, keys)) {
              keys.unshift(route.path)
              return true
            }
          }
        }
        return false
      }
      findParent(routes, path, openKeys)
      return openKeys
    }
  }
}
</script>