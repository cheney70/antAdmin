<template>
  <div class="screenfull" @click="click">
    <component :is="isFullscreen ? 'FullscreenExitOutlined' : 'FullscreenOutlined'" />
  </div>
</template>

<script>
import * as icons from '@ant-design/icons-vue'
import { message } from 'ant-design-vue'
import screenfull from 'screenfull'

export default {
  name: 'ScreenfullButton',
  components: {
    ...icons
  },
  data() {
    return {
      isFullscreen: false
    }
  },
  mounted() {
    this.init()
  },
  beforeUnmount() {
    this.destroy()
  },
  methods: {
    click() {
      if (!screenfull.enabled) {
        message.warning('你的浏览器不支持全屏')
        return false
      }
      screenfull.toggle()
    },
    change() {
      this.isFullscreen = screenfull.isFullscreen
    },
    init() {
      if (screenfull.enabled) {
        screenfull.on('change', this.change)
      }
    },
    destroy() {
      if (screenfull.enabled) {
        screenfull.off('change', this.change)
      }
    }
  }
}
</script>

<style scoped>
.screenfull {
  display: inline-block;
  cursor: pointer;
  fill: #5a5e66;
  width: 20px;
  height: 20px;
  vertical-align: 10px;
}
</style>
