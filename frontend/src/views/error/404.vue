<template>
  <div class="error-page">
    <div class="error-code">404</div>
    <div class="error-desc">抱歉，您访问的页面不存在</div>
    <div class="error-handle">
      <a-button type="primary" @click="goBack">返回</a-button>
      <a-button style="margin-left: 10px" @click="goHome">回到首页</a-button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Error404Page',
  methods: {
    goBack() {
      this.$router.go(-1)
    },
    goHome() {
      this.$router.push('/')
    }
  }
}
</script>

<style lang="scss" scoped>
.error-page {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: #f0f2f5;

  .error-code {
    font-size: 160px;
    font-weight: bold;
    color: #409EFF;
    line-height: 1;
    margin-bottom: 20px;
  }

  .error-desc {
    font-size: 20px;
    color: #606266;
    margin-bottom: 40px;
  }

  .error-handle {
    display: flex;
    justify-content: center;
  }
}
</style>
