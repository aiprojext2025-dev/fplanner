import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'

export const useDashboardStore = defineStore('dashboard', () => {
  const overview = ref(null)
  const charts = ref(null)
  const loading = ref(false)

  async function fetchOverview(month) {
    const currentMonth = month || new Date().toISOString().slice(0, 7)
    const { data } = await api.get('/dashboard/overview', { params: { month: currentMonth } })
    overview.value = data
  }

  async function fetchCharts(month) {
    const { data } = await api.get('/dashboard/charts', { params: { month } })
    charts.value = data
  }

  async function fetchAll(month) {
    loading.value = true
    try {
      await Promise.all([fetchOverview(month), fetchCharts(month)])
    } finally {
      loading.value = false
    }
  }

  return { overview, charts, loading, fetchOverview, fetchCharts, fetchAll }
})
