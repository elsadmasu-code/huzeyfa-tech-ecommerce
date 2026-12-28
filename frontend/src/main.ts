import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { setUnauthorizedHandler } from './services/api'
import { useAuthStore } from './stores/authStore'
import { vCan } from './directives/can'
import './assets/styles/main.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.directive('can', vCan)

const auth = useAuthStore(pinia)

setUnauthorizedHandler(() => {
  auth.clearAuth()
  const current = router.currentRoute.value
  if (current.name !== 'login') {
    router.push({ name: 'login', query: { redirect: current.fullPath } })
  }
})

auth.fetchMe().finally(() => {
  app.use(router)
  app.mount('#app')
})
