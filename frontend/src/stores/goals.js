import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'
import { useOfflineSync } from '../composables/useOfflineSync'

export const useGoalStore = defineStore('goals', () => {
  const goals = ref([])
  const loading = ref(false)
  const { isOnline, saveToLocal, getFromLocal, queueAction } = useOfflineSync()

  async function fetch() {
    loading.value = true
    try {
      if (isOnline.value) {
        const { data } = await api.get('/goals')
        goals.value = data.data
        await saveToLocal('financial_goals', data.data)
      } else {
        goals.value = await getFromLocal('financial_goals')
      }
    } finally {
      loading.value = false
    }
  }

  async function create(form) {
    if (isOnline.value) {
      const { data } = await api.post('/goals', form)
      goals.value.push(data.data)
    } else {
      await queueAction('/goals', 'POST', form)
    }
  }

  async function update(id, form) {
    if (isOnline.value) {
      const { data } = await api.put(`/goals/${id}`, form)
      const idx = goals.value.findIndex(g => g.id === id)
      if (idx !== -1) goals.value[idx] = data.data
    } else {
      await queueAction(`/goals/${id}`, 'PUT', form)
    }
  }

  async function remove(id) {
    if (isOnline.value) {
      await api.delete(`/goals/${id}`)
    } else {
      await queueAction(`/goals/${id}`, 'DELETE', null)
    }
    goals.value = goals.value.filter(g => g.id !== id)
  }

  async function addContribution(goalId, form) {
    if (isOnline.value) {
      const { data } = await api.post(`/goals/${goalId}/contributions`, form)
      const goal = goals.value.find(g => g.id === goalId)
      if (goal) {
        goal.current_amount = parseFloat(goal.current_amount) + parseFloat(form.amount)
        if (!goal.contributions) goal.contributions = []
        goal.contributions.push(data.data)
      }
    } else {
      await queueAction(`/goals/${goalId}/contributions`, 'POST', form)
    }
  }

  async function removeContribution(goalId, contributionId) {
    const goal = goals.value.find(g => g.id === goalId)
    const contrib = goal?.contributions?.find(c => c.id === contributionId)
    if (isOnline.value) {
      await api.delete(`/goals/${goalId}/contributions/${contributionId}`)
    } else {
      await queueAction(`/goals/${goalId}/contributions/${contributionId}`, 'DELETE', null)
    }
    if (goal) {
      goal.current_amount = parseFloat(goal.current_amount) - parseFloat(contrib?.amount || 0)
      goal.contributions = goal.contributions.filter(c => c.id !== contributionId)
    }
  }

  return { goals, loading, fetch, create, update, remove, addContribution, removeContribution }
})
