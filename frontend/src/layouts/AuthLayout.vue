<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <RouterLink to="/" class="text-white text-3xl font-bold">⚡ Huzeyfa Tech</RouterLink>
        <p class="text-blue-200 mt-1">Your Technology, Your Lifestyle</p>
      </div>
      <div class="bg-white rounded-2xl shadow-xl p-8">
        <RouterView />
      </div>
    </div>
  </div>
</template>
