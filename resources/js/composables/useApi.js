import { createFetch } from '@vueuse/core'
import { destr } from 'destr'

export const useApi = createFetch({
  baseUrl: import.meta.env.VITE_API_BASE_URL || '/api',
  fetchOptions: {
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
    },
  },
  options: {
    refetch: true,
    async beforeFetch({ options }) {
      // const accessToken = useCookie('accessToken').value
      const accessToken = localStorage.getItem('accessToken')
      const isFormData = options.body instanceof FormData
      if (accessToken) {
        if (isFormData) {
          options.headers = {
            Accept: 'application/json',
            Authorization: `Bearer ${accessToken}`,
          }
        } else {
          options.headers = {
            ...options.headers,
            Authorization: `Bearer ${accessToken}`,
          }
        }
      }
      
      return { options }
    },
    async afterFetch(ctx) {
      const { data, response } = ctx
      
      // console.log(response.status)
      if (response.status === 401) {
        console.warn('Unauthorized: Redirecting or removing token...')

        localStorage.removeItem('accessToken')
	      localStorage.removeItem('userData')
	      
        await router.push('/login')

        throw new Error('Unauthorized')
      }

      let parsedData = null
      try {
        parsedData = destr(data)
      }
      catch (error) {
        console.error(error)
      }
      
      return { data: parsedData, response }
    },
  },
})
