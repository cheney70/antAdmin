import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import store from './store'
import Antd from 'ant-design-vue'
import 'ant-design-vue/dist/antd.css'
import * as icons from '@ant-design/icons-vue'
import '@/styles/index.scss'

const app = createApp(App)

app.use(store)
app.use(router)
app.use(Antd)

Object.keys(icons).forEach(key => {
  app.component(key, icons[key])
})

app.mount('#app')
