<template>
  <div class="error-page">
    <div class="error-code">4<span>0</span>4</div>
    <div class="error-desc">啊哦~ 你访问的页面不存在</div>
    <div class="error-handle">
      <a-button type="primary" size="large" @click="goBack">返回上一页</a-button>
      <a-button type="primary" size="large" @click="goHome" style="margin-left: 20px">返回首页</a-button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Error404',
  methods: {
    goBack() {
      this.$router.go(-1)
    },
    goHome() {
      this.$router.push({ path: '/' })
    }
  }
}
</script>

<style lang="less" scoped>
.error-page {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  width: 100%;
  height: 100%;
  background: #f3f3f3;
}

.error-code {
  line-height: 1;
  font-size: 250px;
  font-weight: bolder;
  color: #2d8cf0;
  span {
    color: #00a854;
  }
}

.error-desc {
  font-size: 30px;
  color: #777;
}

.error-handle {
  margin-top: 30px;
  padding-bottom: 200px;
}
</style>