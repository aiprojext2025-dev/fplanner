<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-semibold">Laporan Keuangan</h3>
      <input type="month" v-model="selectedMonth" class="input-field w-auto" @change="loadCharts" />
    </div>

    <!-- Monthly Trend Chart -->
    <div class="card mb-6">
      <h4 class="font-medium mb-4">Tren Bulanan ({{ selectedYear }})</h4>
      <div class="relative" style="height: 300px">
        <canvas ref="trendChartRef"></canvas>
      </div>
    </div>

    <!-- Expense by Category -->
    <div class="card">
      <h4 class="font-medium mb-4">Pengeluaran per Kategori</h4>
      <div v-if="charts?.expense_by_category?.length" class="flex flex-col md:flex-row gap-6">
        <div class="relative md:w-1/2" style="height: 300px">
          <canvas ref="pieChartRef"></canvas>
        </div>
        <div class="md:w-1/2 space-y-2">
          <div v-for="item in charts.expense_by_category" :key="item.name" class="flex items-center justify-between text-sm">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full" :style="{ backgroundColor: item.color }" />
              <span>{{ item.name }}</span>
            </div>
            <span class="font-medium">Rp {{ fmt(item.value) }}</span>
          </div>
        </div>
      </div>
      <p v-else class="text-sm text-slate-400 text-center py-10">Belum ada data pengeluaran bulan ini</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick, watch } from 'vue'
import { Chart, registerables } from 'chart.js'
import { useDashboardStore } from '../stores/dashboard'

Chart.register(...registerables)

const dashboard = useDashboardStore()
const trendChartRef = ref(null)
const pieChartRef = ref(null)
const selectedMonth = ref(new Date().toISOString().slice(0, 7))
const selectedYear = ref(new Date().getFullYear())
let trendChart = null
let pieChart = null

const charts = ref(null)

function fmt(n) {
  return Number(n).toLocaleString('id-ID')
}

function renderTrendChart(data) {
  if (!trendChartRef.value) return
  if (trendChart) trendChart.destroy()

  const months = Object.keys(data.monthly_trend || {})
  const labels = months.map(m => {
    const [y, mo] = m.split('-')
    return new Date(y, mo - 1).toLocaleString('id-ID', { month: 'short' })
  })
  const incomeData = months.map(m => data.monthly_trend[m]?.income || 0)
  const expenseData = months.map(m => data.monthly_trend[m]?.expense || 0)

  trendChart = new Chart(trendChartRef.value, {
    type: 'bar',
    data: {
      labels,
      datasets: [
        {
          label: 'Pemasukan',
          data: incomeData,
          backgroundColor: '#22c55e',
          borderRadius: 4,
        },
        {
          label: 'Pengeluaran',
          data: expenseData,
          backgroundColor: '#ef4444',
          borderRadius: 4,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'top' } },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { callback: (v) => 'Rp ' + (v / 1000000).toFixed(1) + 'jt' },
        },
      },
    },
  })
}

function renderPieChart(data) {
  if (!pieChartRef.value) return
  if (pieChart) pieChart.destroy()

  pieChart = new Chart(pieChartRef.value, {
    type: 'doughnut',
    data: {
      labels: data.expense_by_category.map(i => i.name),
      datasets: [{
        data: data.expense_by_category.map(i => i.value),
        backgroundColor: data.expense_by_category.map(i => i.color),
        borderWidth: 2,
        borderColor: '#fff',
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
      },
    },
  })
}

async function loadCharts() {
  await dashboard.fetchCharts(selectedMonth.value)
  charts.value = dashboard.charts
  selectedYear.value = selectedMonth.value.split('-')[0]
  await nextTick()
  if (dashboard.charts) {
    renderTrendChart(dashboard.charts)
    renderPieChart(dashboard.charts)
  }
}

onMounted(loadCharts)
</script>
