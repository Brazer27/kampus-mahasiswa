import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  withCredentials: true
})

// Request interceptor
api.interceptors.request.use(
  config => {

    return config
  },
  error => {
    return Promise.reject(error)
  }
)

// Response interceptor
api.interceptors.response.use(
  response => {
    return response
  },
  error => {
    if (error.response) {
      // Server responded with error
      const { status, data } = error.response
      
      if (status === 401) {
        // Unauthorized - redirect ke login jika ada auth
        console.error('Unauthorized access')
      } else if (status === 403) {
        // Forbidden
        console.error('Access forbidden')
      } else if (status === 404) {
        console.error('Resource not found')
      } else if (status === 422) {
        // Validation error
        console.error('Validation error:', data.errors)
      } else if (status === 429) {
        // Rate limit
        console.error('Too many requests')
      } else if (status >= 500) {
        console.error('Server error')
      }
    } else if (error.request) {
      // Request made but no response
      console.error('Network error - no response from server')
    } else {
      console.error('Error:', error.message)
    }
    
    return Promise.reject(error)
  }
)

export default api