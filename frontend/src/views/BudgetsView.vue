<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-semibold">Budget Bulanan</h3>
      <div class="flex gap-2">
        <input type="month" v-model="selectedMonth" class="input-field w-auto" @change="loadAll" />
        <button @click="openForm()" class="btn-primary text-sm">+ Budget</button>
      </div>
    </div>

    <!-- Summary -->
    <div v-if="store.summary" class="grid grid-cols-3 gap-4 mb-6">
      <div class="card text-center">
        <p class="text-xs text-slate-500">Total Budget</p>
        <p class="text-lg font-bold text-primary-600">Rp {{ fmt(store.summary.total_budget) }}</p>
      </div>
      <div class="card text-center">
        <p class="text-xs text-slate-500">Terpakai</p>
        <p class="text-lg font-bold text-expense">Rp {{ fmt(store.summary.total_spent) }}</p>
      </div>
      <div class="card text-center">
        <p class="text-xs text-slate-500">Sisa</p>
        <p class="text-lg font-bold" :class="store.summary.total_remaining < 0 ? 'text-expense' : 'text-income'">
          Rp {{ fmt(store.summary.total_remaining) }}
        </p>
      </div>
    </div>

    <!-- Budget items -->
    <div class="card">
      <div v-if="store.summary?.items?.length" class="space-y-4">
        <div v-for="item in store.summary.items" :key="item.id">
          <div class="flex items-center justify-between mb-1">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full" :style="{ backgroundColor: item.category_color }" />
              <span class="text-sm font-medium">{{ item.category_name }}</span>
            </div>
            <div class="flex items-center gap-3 text-xs">
              <span class="text-slate-500">Rp {{ fmt(item.spent) }} / Rp {{ fmt(item.budget_amount) }}</span>
              <button @click="openForm(item)" class="text-primary-600 hover:underline">Edit</button>
              <button @click="del(item.id)" class="text-red-500 hover:underline">Hapus</button>
            </div>
          </div>
          <div class="w-full bg-slate-200 rounded-full h-2.5">
            <div
              class="h-2.5 rounded-full transition-all"
              :class="item.percentage > 100 ? 'bg-red-500' : 'bg-primary-500'"
              :style="{ width: Math.min(item.percentage, 100) + '%' }"
            />
          </div>
          <div class="flex justify-between text-xs mt-1">
            <span class="text-slate-400">{{ item.percentage }}%</span>
            <span class="text-slate-400" :class="{ 'text-expense': item.remaining < 0 }">
              Sisa: Rp {{ fmt(item.remaining) }}
            </span>
          </div>
        </div>
      </div>
      <p v-else class="text-sm text-slate-400 text-center py-10">Belum ada budget bulan ini</p>
    </div>

    <!-- Form Modal -->
    <div v-if="showForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showForm = false">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-sm mx-4 p-6">
        <h3 class="text-lg font-semibold mb-4">{{ editing ? 'Edit' : 'Tambah' }} Budget</h3>
        <form @submit.prevent="save" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
            <select v-model="form.category_id" class="input-field" required>
              <option value="">Pilih</option>
              <option v-for="c in catStore.expenseCategories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah Budget</label>
            <input v-model="form.amount" type="number" min="0" class="input-field" required />
          </div>
          <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary flex-1">Simpan</button>
            <button type="button" @click="showForm = false" class="btn-secondary flex-1">Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useBudgetStore } from '../stores/budgets'
import { useCategoryStore } from '../stores/categories'

const store = useBudgetStore()
const catStore = useCategoryStore()
const selectedMonth = ref(new Date().toISOString().slice(0, 8) + '01')
const showForm = ref(false)
const editing = ref(null)

const form = reactive({
  category_id: '',
  amount: '',
  month: selectedMonth.value,
})

function fmt(n) {
  return Number(n).toLocaleString('id-ID')
}

function openForm(item = null) {
  editing.value = item
  if (item) {
    form.category_id = item.category_id
    form.amount = item.budget_amount || item.amount
    form.month = selectedMonth.value
  } else {
    form.category_id = ''
    form.amount = ''
    form.month = selectedMonth.value
  }
  showForm.value = true
}

async function save() {
  if (editing.value) {
    await store.update(editing.value.id, { ...form, amount: parseFloat(form.amount) })
  } else {
    await store.create({ ...form, amount: parseFloat(form.amount) })
  }
  showForm.value = false
  editing.value = null
  await loadAll()
}

async function del(id) {
  if (confirm('Hapus budget ini?')) {
    await store.remove(id)
    await loadAll()
  }
}

async function loadAll() {
  await Promise.all([store.fetch(selectedMonth.value), store.fetchSummary(selectedMonth.value)])
}

onMounted(async () => {
  await catStore.fetch()
  await loadAll()
})
</script>
