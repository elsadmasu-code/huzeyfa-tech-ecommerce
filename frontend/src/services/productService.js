import api from './api'
export const productService = {
  list:     params => api.get('/products', { params }),
  featured: ()     => api.get('/products/featured'),
  show:     slug   => api.get(`/products/${slug}`),
}
