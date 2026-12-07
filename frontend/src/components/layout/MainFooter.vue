<template>
  <footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <h3 class="text-white font-bold text-lg mb-3">⚡ Huzeyfa Tech</h3>
        <p class="text-sm">Your Technology, Your Lifestyle. Quality electronics and accessories in Addis Ababa.</p>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-3">Quick Links</h4>
        <ul class="space-y-2 text-sm">
          <li><RouterLink to="/shop" class="hover:text-white">Shop</RouterLink></li>
          <li><RouterLink to="/about" class="hover:text-white">About</RouterLink></li>
          <li><RouterLink to="/contact" class="hover:text-white">Contact</RouterLink></li>
          <li><RouterLink to="/faq" class="hover:text-white">FAQ</RouterLink></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-3">Contact</h4>
        <p class="text-sm">📞 +251 900 000 000</p>
        <p class="text-sm">📧 info@huzeyfatech.com</p>
        <p class="text-sm">📍 Addis Ababa, Ethiopia</p>
      </div>
    </div>
    <div class="border-t border-gray-800 text-center py-4 text-xs text-gray-500">
      © {{ new Date().getFullYear() }} Huzeyfa Tech. All rights reserved.
    </div>
  </footer>
</template>
