export const setupGuards = router => {
  router.beforeEach(to => {
    if (to.meta.public) {
      return true
    }

    const isLoggedIn = !!(localStorage.getItem('accessToken'))
    
    if (to.meta.unauthenticatedOnly) {
      if (isLoggedIn) {
        return { name: 'index' }
      } else {
        return true
      }
    }

    if (!isLoggedIn) {
      return {
        name: 'login',
        query: {
          ...to.query,
          to: to.fullPath !== '/' ? to.fullPath : undefined,
        }
      }
    }
  })

  return true
}
