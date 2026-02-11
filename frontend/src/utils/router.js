import Layout from '@/layouts/Layout'

export function filterAsyncRoutes(routes, permissions) {
  const res = []
  routes.forEach(route => {
    const tmp = { ...route }
    if (hasPermission(permissions, tmp)) {
      if (tmp.children) {
        tmp.children = filterAsyncRoutes(tmp.children, permissions)
      }
      res.push(tmp)
    }
  })
  return res
}

function hasPermission(permissions, route) {
  if (route.meta && route.meta.permission) {
    return permissions.includes(route.meta.permission)
  }
  return true
}

export function convertMenusToRoutes(menus) {
  const routes = []
  
  if (!menus || !Array.isArray(menus)) {
    return routes
  }
  
  menus.forEach(menu => {
    const route = {
      path: menu.path,
      name: menu.name,
      component: menu.type === 1 ? Layout : loadComponent(menu.component),
      meta: {
        title: menu.title,
        icon: menu.icon,
        hidden: menu.is_hidden === true || menu.is_hidden === 1,
        keepAlive: menu.keep_alive === true || menu.keep_alive === 1
      }
    }
    
    if (menu.children && menu.children.length > 0) {
      route.children = convertMenusToRoutes(menu.children)
    }
    
    routes.push(route)
  })
  
  return routes
}

function loadComponent(componentPath) {
  if (!componentPath || componentPath === 'Layout') {
    return Layout
  }
  
  return () => import(`@/views/${componentPath}`).catch(() => {
    console.error(`加载组件失败: ${componentPath}`)
    return import('@/views/error/404')
  })
}

export function generateRoutesFromMenus(menus, permissions) {
  const routes = convertMenusToRoutes(menus)
  return filterAsyncRoutes(routes, permissions)
}
