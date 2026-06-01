import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../services/api'
import { useOfflineSync } from '../composables/useOfflineSync'

export const useCategoryStore = defineStore('categories', () => {
  const categories = ref([])
  const loading = ref(false)
  const { isOnline, saveToLocal, getFromLocal, queueAction } = useOfflineSync()

  const incomeCategories = computed(() =>
    categories.value.filter(c => c.type === 'income')
  )
  const expenseCategories = computed(() =>
    categories.value.filter(c => c.type === 'expense')
  )

  async function fetch() {
    loading.value = true
    try {
      if (isOnline.value) {
        const { data } = await api.get('/categories')
        categories.value = data.data
        await saveToLocal('categories', data.data)
      } else {
        categories.value = await getFromLocal('categories')
      }
    } finally {
      loading.value = false
    }
  }

  async function create(form) {
    if (isOnline.value) {
      const { data } = await api.post('/categories', form)
      categories.value.push(data.data)
    } else {
      await queueAction('/categories', 'POST', form)
    }
  }

  async function update(id, form) {
    if (isOnline.value) {
      const { data } = await api.put(`/categories/${id}`, form)
      const idx = categories.value.findIndex(c => c.id === id)
      if (idx !== -1) categories.value[idx] = data.data
    } else {
      await queueAction(`/categories/${id}`, 'PUT', form)
    }
  }

  async function remove(id) {
    if (isOnline.value) {
      await api.delete(`/categories/${id}`)
    } else {
      await queueAction(`/categories/${id}`, 'DELETE', null)
    }
    categories.value = categories.value.filter(c => c.id !== id)
  }

  return { categories, loading, incomeCategories, expenseCategories, fetch, create, update, remove }
})
