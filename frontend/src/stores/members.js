import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'
import { useOfflineSync } from '../composables/useOfflineSync'

export const useMemberStore = defineStore('members', () => {
  const members = ref([])
  const loading = ref(false)
  const { isOnline, saveToLocal, getFromLocal, queueAction } = useOfflineSync()

  async function fetch() {
    loading.value = true
    try {
      if (isOnline.value) {
        const { data } = await api.get('/members')
        members.value = data.data
        await saveToLocal('members', data.data)
      } else {
        members.value = await getFromLocal('members')
      }
    } finally {
      loading.value = false
    }
  }

  async function create(form) {
    if (isOnline.value) {
      const { data } = await api.post('/members', form)
      members.value.push(data.data)
    } else {
      await queueAction('/members', 'POST', form)
    }
  }

  async function update(id, form) {
    if (isOnline.value) {
      const { data } = await api.put(`/members/${id}`, form)
      const idx = members.value.findIndex(m => m.id === id)
      if (idx !== -1) members.value[idx] = data.data
    } else {
      await queueAction(`/members/${id}`, 'PUT', form)
    }
  }

  async function remove(id) {
    if (isOnline.value) {
      await api.delete(`/members/${id}`)
    } else {
      await queueAction(`/members/${id}`, 'DELETE', null)
    }
    members.value = members.value.filter(m => m.id !== id)
  }

  return { members, loading, fetch, create, update, remove }
})
