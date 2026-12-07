<template>
  <RouterView />
  <!-- Global notifications -->
  <div class="fixed top-4 right-4 z-50 flex flex-col gap-2">
    <TransitionGroup name="notif">
      <div
        v-for="n in notif.notifications"
        :key="n.id"
        class="px-4 py-3 rounded-lg shadow-lg text-white text-sm font-medium max-w-xs"
        :class="{
          'bg-green-500': n.type === 'success',
          'bg-red-500':   n.type === 'error',
          'bg-blue-500':  n.type === 'info',
        }"
      >{{ n.message }}</div>
    </TransitionGroup>
  </div>
</template>

<script setup>
import { useNotificationStore } from '@/stores/notificationStore'
const notif = useNotificationStore()
</script>

<style>
.notif-enter-active, .notif-leave-active { transition: all .3s ease; }
.notif-enter-from  { opacity: 0; transform: translateX(100%); }
.notif-leave-to    { opacity: 0; transform: translateX(100%); }
</style>
