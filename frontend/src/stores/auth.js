import axios from 'axios'

// Configure axios base URL
axios.defaults.baseURL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000'

class AuthStore {
  constructor() {
    this.user = null
    this.token = localStorage.getItem('token')
    this.setupAxiosInterceptors()
  }

  setupAxiosInterceptors() {
    // Add token to requests
    axios.interceptors.request.use((config) => {
      if (this.token) {
        config.headers.Authorization = `Bearer ${this.token}`
      }
      return config
    })

    // Handle token expiration
    axios.interceptors.response.use(
      (response) => response,
      (error) => {
        if (error.response?.status === 401) {
          this.logout()
          window.location.href = '/login'
        }
        return Promise.reject(error)
      }
    )
  }

  async login(email, password) {
    try {
      const response = await axios.post('/api/login', { email, password })
      this.user = response.data.user
      this.token = response.data.token
      localStorage.setItem('token', this.token)
      return { success: true }
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Login failed' 
      }
    }
  }

  async register(name, email, password) {
    try {
      const response = await axios.post('/api/register', { name, email, password })
      this.user = response.data.user
      this.token = response.data.token
      localStorage.setItem('token', this.token)
      return { success: true }
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Registration failed' 
      }
    }
  }

  async logout() {
    try {
      if (this.token) {
        await axios.post('/api/logout')
      }
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      this.user = null
      this.token = null
      localStorage.removeItem('token')
    }
  }

  isAuthenticated() {
    return !!this.token
  }

  getUser() {
    return this.user
  }
}

export const authStore = new AuthStore()