<template>
  <template v-if="!item.meta || !item.meta.hidden">
    <template v-if="!item.children || item.children.length === 0">
      <a-menu-item :key="resolvePath(item.path)">
        <template #icon>
          <component :is="getIcon(item.meta && item.meta.icon)" />
        </template>
        {{ item.meta && item.meta.title }}
      </a-menu-item>
    </template>

    <template v-else-if="hasOneShowingChild(item.children, item) && (!onlyOneChild.children || onlyOneChild.noShowingChildren) && onlyOneChild.meta">
      <a-menu-item :key="resolvePath(onlyOneChild.path)">
        <template #icon>
          <component :is="getIcon(onlyOneChild.meta.icon || (item.meta && item.meta.icon))" />
        </template>
        {{ onlyOneChild.meta.title }}
      </a-menu-item>
    </template>

    <a-sub-menu v-else :key="resolvePath(item.path)">
      <template #icon>
        <component :is="getIcon(item.meta && item.meta.icon)" />
      </template>
      <template #title>{{ item.meta && item.meta.title }}</template>
      <template v-for="child in item.children" :key="child.path">
        <menu-item :item="child" :base-path="resolvePath(child.path)" />
      </template>
    </a-sub-menu>
  </template>
</template>

<script>
import * as icons from '@ant-design/icons-vue'
import { isExternal } from '@/utils/validate'

export default {
  name: 'MenuItem',
  components: { ...icons },
  props: {
    item: {
      type: Object,
      required: true
    },
    basePath: {
      type: String,
      default: ''
    }
  },
  data() {
    this.onlyOneChild = null
    return {}
  },
  methods: {
    hasOneShowingChild(children = []) {
      if (!children || !Array.isArray(children) || children.length === 0) {
        this.onlyOneChild = null
        return false
      }
      
      const showingChildren = children.filter(item => {
        if (item.meta && item.meta.hidden) {
          return false
        } else {
          return true
        }
      })
      
      if (showingChildren.length === 1) {
        this.onlyOneChild = showingChildren[0]
        return true
      }
      
      this.onlyOneChild = null
      return false
    },
    resolvePath(routePath) {
      if (isExternal(routePath)) {
        return routePath
      }
      if (isExternal(this.basePath)) {
        return this.basePath
      }
      
      if (routePath.startsWith('/')) {
        return routePath
      }
      
      if (!this.basePath) {
        return '/' + routePath.replace(/^\//, '')
      }
      return this.basePath.replace(/\/$/, '') + '/' + routePath.replace(/^\//, '')
    },
    getIcon(iconName) {
      if (!iconName) {
        return null
      }
      return icons[iconName]
    }
  }
}
</script>
