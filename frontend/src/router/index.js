import { createRouter, createWebHistory } from 'vue-router/dist/vue-router.mjs'
import store from '@/store'
import { getToken } from '@/utils/auth'
import NProgress from 'nprogress'
import 'nprogress/nprogress.css'
import { generateRoutesFromMenus } from '@/utils/router'

NProgress.configure({ showSpinner: false })

export const constantRoutes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/views/login/index'),
    meta: { title: '登录', hidden: true }
  },
  {
    path: '/',
    component: () => import('@/layouts/Layout'),
    redirect: '/dashboard',
    children: [
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('@/views/dashboard/index'),
        meta: { title: '首页', icon: 'dashboard' }
      },
      {
        path: 'profile',
        name: 'Profile',
        component: () => import('@/views/profile/index'),
        meta: { title: '个人中心', icon: 'user' }
      }
    ]
  },
  {
    path: '/404',
    component: () => import('@/views/error/404'),
    meta: { title: '404', hidden: true }
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/404',
    hidden: true
  }
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  scrollBehavior: () => ({ top: 0 }),
  routes: constantRoutes
})

const whiteList = ['/login']

router.beforeEach(async (to, from, next) => {
  NProgress.start()
  
  const hasToken = getToken()
  
  if (hasToken) {
    if (to.path === '/login') {
      next({ path: '/' })
      NProgress.done()
      return
    } else {
      const hasUserInfo = store.getters.userInfo
      
      if (hasUserInfo) {
        next()
        return
      } else {
        try {
          await store.dispatch('user/getInfo')
          
          const menusLoaded = store.state.permission.menusLoaded
          
          if (!menusLoaded) {
            const menus = await store.dispatch('permission/fetchUserMenus')
            
            const permissions = store.getters.userInfo.permissions || []
            
            const accessedRoutes = generateRoutesFromMenus(menus, permissions)
            
            accessedRoutes.forEach(route => {
              router.addRoute(route)
            })
            store.commit('permission/SET_ROUTES', accessedRoutes)
            
            next({ ...to, replace: true })
          } else {
            next()
          }
        } catch (error) {
          console.error('Failed to fetch user info:', error)
          await store.dispatch('user/resetToken')
          next(`/login?redirect=${to.path}`)
          NProgress.done()
        }
      }
    }
  } else {
    if (whiteList.indexOf(to.path) !== -1) {
      next()
    } else {
      next(`/login?redirect=${to.path}`)
      NProgress.done()
    }
  }
})

router.afterEach(() => {
  NProgress.done()
})

export function resetRouter() {
  const newRouter = createRouter({
    history: createWebHistory(process.env.BASE_URL),
    scrollBehavior: () => ({ top: 0 }),
    routes: constantRoutes
  })
  router.matcher = newRouter.matcher
}

export default router
