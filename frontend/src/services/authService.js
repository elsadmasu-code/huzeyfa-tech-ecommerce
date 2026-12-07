import api from './api'
export const authService = {
  register: d  => api.post('/register', d),
  login:    d  => api.post('/login', d),
  logout:   () => api.post('/logout'),
  me:       () => api.get('/me'),
}
