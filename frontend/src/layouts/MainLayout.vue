<template>
  <div class="min-h-screen flex flex-col bg-gray-50">
    <MainHeader />
    <main class="flex-1">
      <RouterView />
    </main>
    <MainFooter />
    <WhatsAppButton />
  </div>
</template>

<script setup>
import MainHeader from '@/components/layout/MainHeader.vue'
import MainFooter from '@/components/layout/MainFooter.vue'
import WhatsAppButton from '@/components/layout/WhatsAppButton.vue'
</script>
