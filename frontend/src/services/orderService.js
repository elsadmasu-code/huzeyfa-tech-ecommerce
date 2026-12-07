import api from './api'
export const orderService = {
  list:   ()       => api.get('/orders'),
  show:   id       => api.get(`/orders/${id}`),
  place:  d        => api.post('/orders', d),
}
