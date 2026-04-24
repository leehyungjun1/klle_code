import axios from 'axios'

const api = axios.create({
    baseURL: `${import.meta.env.VITE_API_URL}/api`,
    headers: {
        'Content-Type': 'application/json',
    },
})

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('admin_token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }

    if (config.data instanceof FormData) {
        delete config.headers['Content-Type']
    }

    return config
})

api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            const isLoginRequest = error.config?.url?.includes('/auth/login')
            const isAdminRoute   = window.location.pathname.startsWith('/admin')
            if (!isLoginRequest && isAdminRoute) {
                localStorage.removeItem('admin_token')
                localStorage.removeItem('admin')
                window.location.href = '/admin/login'
            }
        }
        return Promise.reject(error)
    }
)

export default api