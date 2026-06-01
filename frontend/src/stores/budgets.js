import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'
import { useOfflineSync } from '../composables/useOfflineSync'

export const useBudgetStore = defineStore('budgets', () => {
  const budgets = ref([])
  const summary = ref(null)
  const loading = ref(false)
  const { isOnline, saveToLocal, getFromLocal, queueAction } = useOfflineSync()

  async function fetch(month) {
    loading.value = true
    try {
      if (isOnline.value) {
        const { data } = await api.get('/budgets', { params: { month } })
        budgets.value = data.data
        await saveToLocal('budgets', data.data)
      } else {
        budgets.value = await getFromLocal('budgets')
      }
    } finally {
      loading.value = false
    }
  }

  async function fetchSummary(month) {
    if (!isOnline.value) return
    const { data } = await api.get('/budgets/summary/data', { params: { month } })
    summary.value = data
  }

  async function create(form) {
    if (isOnline.value) {
      const { data } = await api.post('/budgets', form)
      budgets.value.push(data.data)
    } else {
      await queueAction('/budgets', 'POST', form)
    }
  }

  async function update(id, form) {
    if (isOnline.value) {
      const { data } = await api.put(`/budgets/${id}`, form)
      const idx = budgets.value.findIndex(b => b.id === id)
      if (idx !== -1) budgets.value[idx] = data.data
    } else {
      await queueAction(`/budgets/${id}`, 'PUT', form)
    }
  }

  async function remove(id) {
    if (isOnline.value) {
      await api.delete(`/budgets/${id}`)
    } else {
      await queueAction(`/budgets/${id}`, 'DELETE', null)
    }
    budgets.value = budgets.value.filter(b => b.id !== id)
  }

  return { budgets, summary, loading, fetch, fetchSummary, create, update, remove }
})
