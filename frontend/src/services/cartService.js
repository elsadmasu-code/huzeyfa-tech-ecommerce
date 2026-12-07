import api from './api'
export const cartService = {
  get:    ()           => api.get('/cart'),
  add:    d            => api.post('/cart', d),
  update: (id, d)      => api.put(`/cart/${id}`, d),
  remove: id           => api.delete(`/cart/${id}`),
  clear:  ()           => api.delete('/cart'),
}
