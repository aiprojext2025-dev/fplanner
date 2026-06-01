<template>
  <div class="max-w-2xl mx-auto space-y-6">
    <!-- Calculator Tabs -->
    <div class="card">
      <div class="flex border-b border-slate-200 mb-4">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="activeTab = tab.id"
          class="px-4 py-2 text-sm font-medium border-b-2 transition-colors"
          :class="activeTab === tab.id
            ? 'border-primary-600 text-primary-600'
            : 'border-transparent text-slate-500 hover:text-slate-700'"
        >
          {{ tab.label }}
        </button>
      </div>

      <!-- Compound Interest -->
      <form v-if="activeTab === 'compound'" @submit.prevent="calcCompound" class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Modal Awal (Rp)</label>
            <input v-model="compound.principal" type="number" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Setoran Bulanan (Rp)</label>
            <input v-model="compound.monthly" type="number" class="input-field" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Bunga per Tahun (%)</label>
            <input v-model="compound.rate" type="number" step="0.01" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jangka Waktu (Tahun)</label>
            <input v-model="compound.years" type="number" class="input-field" required />
          </div>
        </div>
        <button type="submit" class="btn-primary">Hitung</button>
        <div v-if="compound.result" class="bg-primary-50 rounded-lg p-4 mt-3">
          <p class="text-xs text-primary-600 mb-1">Hasil Investasi</p>
          <p class="text-2xl font-bold text-primary-700">Rp {{ fmt(compound.result.futureValue) }}</p>
          <div class="grid grid-cols-2 gap-2 mt-2 text-xs text-primary-600">
            <span>Total Setoran: Rp {{ fmt(compound.result.totalInvested) }}</span>
            <span>Bunga: Rp {{ fmt(compound.result.interestEarned) }}</span>
          </div>
        </div>
      </form>

      <!-- Lump Sum -->
      <form v-if="activeTab === 'lumpsum'" @submit.prevent="calcLumpSum" class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Investasi Awal (Rp)</label>
            <input v-model="lumpsum.principal" type="number" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Bunga per Tahun (%)</label>
            <input v-model="lumpsum.rate" type="number" step="0.01" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jangka Waktu (Tahun)</label>
            <input v-model="lumpsum.years" type="number" class="input-field" required />
          </div>
        </div>
        <button type="submit" class="btn-primary">Hitung</button>
        <div v-if="lumpsum.result" class="bg-primary-50 rounded-lg p-4 mt-3">
          <p class="text-xs text-primary-600 mb-1">Nilai Akhir</p>
          <p class="text-2xl font-bold text-primary-700">Rp {{ fmt(lumpsum.result) }}</p>
        </div>
      </form>

      <!-- Inflation -->
      <form v-if="activeTab === 'inflation'" @submit.prevent="calcInflation" class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Nilai Saat Ini (Rp)</label>
            <input v-model="inflation.presentValue" type="number" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Inflasi per Tahun (%)</label>
            <input v-model="inflation.rate" type="number" step="0.01" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jangka Waktu (Tahun)</label>
            <input v-model="inflation.years" type="number" class="input-field" required />
          </div>
        </div>
        <button type="submit" class="btn-primary">Hitung</button>
        <div v-if="inflation.result" class="bg-primary-50 rounded-lg p-4 mt-3">
          <p class="text-xs text-primary-600 mb-1">Nilai Masa Depan (disesuaikan inflasi)</p>
          <p class="text-2xl font-bold text-primary-700">Rp {{ fmt(inflation.result) }}</p>
        </div>
      </form>

      <!-- Loan Calculator -->
      <form v-if="activeTab === 'loan'" @submit.prevent="calcLoan" class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah Pinjaman (Rp)</label>
            <input v-model="loan.principal" type="number" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Bunga per Tahun (%)</label>
            <input v-model="loan.rate" type="number" step="0.01" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tenor (Bulan)</label>
            <input v-model="loan.months" type="number" class="input-field" required />
          </div>
        </div>
        <button type="submit" class="btn-primary">Hitung</button>
        <div v-if="loan.result" class="bg-primary-50 rounded-lg p-4 mt-3">
          <p class="text-xs text-primary-600 mb-1">Angsuran Bulanan</p>
          <p class="text-2xl font-bold text-primary-700">Rp {{ fmt(loan.result.monthlyPayment) }}</p>
          <div class="grid grid-cols-2 gap-2 mt-2 text-xs text-primary-600">
            <span>Total Bayar: Rp {{ fmt(loan.result.totalPayment) }}</span>
            <span>Total Bunga: Rp {{ fmt(loan.result.totalInterest) }}</span>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'

const activeTab = ref('compound')

const tabs = [
  { id: 'compound', label: 'Bunga Majemuk' },
  { id: 'lumpsum', label: 'Investasi Sekaligus' },
  { id: 'inflation', label: 'Inflasi' },
  { id: 'loan', label: 'Kredit' },
]

function fmt(n) {
  return Number(n).toLocaleString('id-ID')
}

// Compound Interest
const compound = reactive({
  principal: '10000000',
  monthly: '1000000',
  rate: '6',
  years: '10',
  result: null,
})

function calcCompound() {
  const P = parseFloat(compound.principal)
  const M = parseFloat(compound.monthly) || 0
  const r = parseFloat(compound.rate) / 100 / 12
  const n = parseFloat(compound.years) * 12
  const fv = P * Math.pow(1 + r, n) + (M * (Math.pow(1 + r, n) - 1)) / r
  const totalInvested = P + M * n
  compound.result = {
    futureValue: Math.round(fv),
    totalInvested: Math.round(totalInvested),
    interestEarned: Math.round(fv - totalInvested),
  }
}

// Lump Sum
const lumpsum = reactive({ principal: '50000000', rate: '6', years: '10', result: null })

function calcLumpSum() {
  const P = parseFloat(lumpsum.principal)
  const r = parseFloat(lumpsum.rate) / 100
  const n = parseFloat(lumpsum.years)
  lumpsum.result = Math.round(P * Math.pow(1 + r, n))
}

// Inflation
const inflation = reactive({ presentValue: '10000000', rate: '4', years: '20', result: null })

function calcInflation() {
  const PV = parseFloat(inflation.presentValue)
  const r = parseFloat(inflation.rate) / 100
  const n = parseFloat(inflation.years)
  inflation.result = Math.round(PV * Math.pow(1 + r, n))
}

// Loan
const loan = reactive({ principal: '100000000', rate: '9', months: '60', result: null })

function calcLoan() {
  const P = parseFloat(loan.principal)
  const r = parseFloat(loan.rate) / 100 / 12
  const n = parseFloat(loan.months)
  const monthly = r > 0 ? (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1) : P / n
  loan.result = {
    monthlyPayment: Math.round(monthly),
    totalPayment: Math.round(monthly * n),
    totalInterest: Math.round(monthly * n - P),
  }
}
</script>
