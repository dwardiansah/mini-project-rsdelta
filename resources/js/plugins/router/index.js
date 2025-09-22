import { createRouter, createWebHistory } from 'vue-router'
import { setupGuards } from './guards'
import { routes } from './routes'

const redirects = [
{ path: '/', 
    name: 'index',
    redirect: to => {
      // TODO: Get type from backend
      const userRawData = localStorage.getItem('userData')
      const userData = JSON.parse(userRawData || '{}')
      const userRole = userData?.role
      console.log(userRole)
      
      if (userRole === 'administrator')
        return { name: 'dashboard' }
      if (userRole === 'dokter')
        return { name: 'dashboard-dokter' }
      if (userRole === 'apoteker')
        return { name: 'dashboard-apoteker' }
      
      return { name: 'login', query: to.query }
    },
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [...routes, ...redirects],
})

setupGuards(router)
export default function (app) {
  app.use(router)
}
export { router }
