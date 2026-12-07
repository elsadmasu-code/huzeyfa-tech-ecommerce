import api from './api'
export const categoryService = {
  list: () => api.get('/categories'),
  show: slug => api.get(`/categories/${slug}`),
}
