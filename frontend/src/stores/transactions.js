import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'
import { useOfflineSync } from '../composables/useOfflineSync'

export const useTransactionStore = defineStore('transactions', () => {
  const transactions = ref([])
  const loading = ref(false)
  const { isOnline, saveToLocal, getFromLocal, queueAction, syncPending } = useOfflineSync()

  async function fetch(filters = {}) {
    loading.value = true
    try {
      if (isOnline.value) {
        const params = {}
        if (filters.type) params.type = filters.type
        if (filters.category_id) params.category_id = filters.category_id
        if (filters.member_id) params.member_id = filters.member_id
        if (filters.start_date) params.start_date = filters.start_date
        if (filters.end_date) params.end_date = filters.end_date
        if (filters.search) params.search = filters.search
        const { data } = await api.get('/transactions', { params })
        transactions.value = data.data
      } else {
        transactions.value = await getFromLocal('transactions')
      }
    } finally {
      loading.value = false
    }
  }

  async function create(form) {
    if (isOnline.value) {
      const { data } = await api.post('/transactions', form)
      transactions.value.unshift(data.data)
      await syncPending()
    } else {
      await queueAction('/transactions', 'POST', form)
    }
  }

  async function update(id, form) {
    if (isOnline.value) {
      const { data } = await api.put(`/transactions/${id}`, form)
      const idx = transactions.value.findIndex(t => t.id === id)
      if (idx !== -1) transactions.value[idx] = data.data
    } else {
      await queueAction(`/transactions/${id}`, 'PUT', form)
    }
  }

  async function remove(id) {
    if (isOnline.value) {
      await api.delete(`/transactions/${id}`)
    } else {
      await queueAction(`/transactions/${id}`, 'DELETE', null)
    }
    transactions.value = transactions.value.filter(t => t.id !== id)
  }

  return { transactions, loading, fetch, create, update, remove }
})
