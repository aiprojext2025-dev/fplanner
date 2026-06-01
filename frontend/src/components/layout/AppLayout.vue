<template>
  <div class="flex h-screen overflow-hidden">
    <div
      v-if="sidebarOpen"
      class="fixed inset-0 z-40 bg-black/50 lg:hidden"
      @click="sidebarOpen = false"
    />

    <aside
      :class="[
        'fixed lg:static inset-y-0 left-0 z-50 w-64 bg-primary-800 text-white flex flex-col transition-transform duration-300',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <div class="flex items-center gap-3 px-5 py-5 border-b border-primary-700">
        <div class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center text-lg font-bold">
          FP
        </div>
        <div>
          <h1 class="text-sm font-semibold">Financial Planner</h1>
          <p class="text-xs text-primary-300">Kelola Keuangan</p>
        </div>
      </div>

      <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <router-link
          v-for="item in menuItems"
          :key="item.name"
          :to="{ name: item.name }"
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors duration-150"
          :class="isActive(item.name) ? 'bg-primary-700 text-white' : 'text-primary-200 hover:bg-primary-700/50 hover:text-white'"
          @click="sidebarOpen = false"
        >
          <span v-html="item.icon"></span>
          <span>{{ item.label }}</span>
        </router-link>
      </nav>

      <div class="p-4 border-t border-primary-700">
        <div class="flex items-center gap-2 text-xs text-primary-300">
          <span class="w-2 h-2 rounded-full" :class="isOnline ? 'bg-green-400' : 'bg-red-400'" />
          <span>{{ isOnline ? 'Online' : 'Offline' }}</span>
          <span v-if="pendingCount" class="ml-auto bg-yellow-500/20 text-yellow-300 px-1.5 py-0.5 rounded text-[10px]">
            {{ pendingCount }} pending
          </span>
        </div>
      </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
      <header class="bg-white border-b border-slate-200 px-4 lg:px-6 py-3 flex items-center gap-4">
        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h2 class="text-lg font-semibold text-slate-700">{{ pageTitle }}</h2>
      </header>

      <main class="flex-1 overflow-y-auto p-4 lg:p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useOfflineSync } from '../../composables/useOfflineSync'

const route = useRoute()
const { isOnline, pendingCount, syncPending, updatePendingCount } = useOfflineSync()
const sidebarOpen = ref(false)

const menuItems = [
  { name: 'dashboard', label: 'Dashboard', icon: '&#x2302;' },
  { name: 'transactions', label: 'Transaksi', icon: '&#x21C4;' },
  { name: 'budgets', label: 'Budget', icon: '&#x1F4B0;' },
  { name: 'goals', label: 'Goals', icon: '&#x1F3AF;' },
  { name: 'reports', label: 'Laporan', icon: '&#x1F4CA;' },
  { name: 'calculator', label: 'Kalkulator', icon: '&#x1F5D2;' },
  { name: 'categories', label: 'Kategori', icon: '&#x1F3F7;' },
  { name: 'members', label: 'Anggota', icon: '&#x1F465;' },
]

const pageTitle = computed(() => route.meta?.title || 'Dashboard')

function isActive(name) {
  return route.name === name
}

onMounted(() => {
  if (isOnline.value) syncPending()
  updatePendingCount()
})
</script>
