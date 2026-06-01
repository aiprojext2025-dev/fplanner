<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-semibold">Tujuan Keuangan</h3>
      <button @click="openForm()" class="btn-primary text-sm">+ Goal Baru</button>
    </div>

    <!-- Goals Grid -->
    <div class="grid md:grid-cols-2 gap-4">
      <div v-for="g in store.goals" :key="g.id" class="card">
        <div class="flex items-start justify-between mb-3">
          <div>
            <h4 class="font-semibold">{{ g.name }}</h4>
            <span class="badge text-xs mt-1" :class="statusClass(g.status)">
              {{ statusLabel(g.status) }}
            </span>
            <span class="badge text-xs mt-1 ml-1" :class="priorityClass(g.priority)">
              {{ g.priority === 'high' ? 'Prioritas Tinggi' : g.priority === 'medium' ? 'Sedang' : 'Rendah' }}
            </span>
          </div>
          <button @click="openForm(g)" class="text-xs text-primary-600 hover:underline">Edit</button>
        </div>

        <div class="mb-3">
          <div class="flex justify-between text-sm mb-1">
            <span>Rp {{ fmt(g.current_amount) }}</span>
            <span class="text-slate-500">Rp {{ fmt(g.target_amount) }}</span>
          </div>
          <div class="w-full bg-slate-200 rounded-full h-3">
            <div
              class="h-3 rounded-full transition-all"
              :style="{ width: g.progress_percentage + '%', backgroundColor: g.color }"
            />
          </div>
          <p class="text-center text-xs text-slate-500 mt-1">{{ g.progress_percentage }}% tercapai</p>
        </div>

        <p class="text-xs text-slate-400 mb-3">Target: {{ g.target_date }}</p>

        <!-- Contributions list -->
        <details class="mb-3" v-if="g.contributions?.length">
          <summary class="text-xs text-primary-600 cursor-pointer hover:underline">
            {{ g.contributions.length }} kontribusi
          </summary>
          <div class="mt-2 space-y-1 max-h-40 overflow-y-auto">
            <div v-for="c in g.contributions" :key="c.id" class="flex justify-between text-xs py-1 border-b border-slate-50">
              <span>
                {{ c.date }}
                <span v-if="c.note" class="text-slate-400"> - {{ c.note }}</span>
              </span>
              <div class="flex items-center gap-2">
                <span class="text-income font-medium">+Rp {{ fmt(c.amount) }}</span>
                <button @click="removeContrib(g.id, c.id)" class="text-red-400 hover:text-red-600">&times;</button>
              </div>
            </div>
          </div>
        </details>

        <!-- Add contribution -->
        <form @submit.prevent="addContrib(g.id)" class="flex gap-2">
          <input
            v-model="contribAmounts[g.id]"
            type="number"
            step="0.01"
            min="0.01"
            placeholder="Jumlah"
            class="input-field flex-1 text-sm"
            required
          />
          <input
            v-model="contribNotes[g.id]"
            placeholder="Catatan"
            class="input-field w-24 text-sm"
          />
          <button type="submit" class="btn-primary text-xs px-3">Tambah</button>
        </form>
      </div>
    </div>

    <p v-if="!store.goals.length && !store.loading" class="text-center text-slate-400 py-12">
      Belum ada tujuan keuangan. Tambahkan goal pertama!
    </p>

    <!-- Form Modal -->
    <div v-if="showForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showForm = false">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold mb-4">{{ editing ? 'Edit' : 'Tambah' }} Goal</h3>
        <form @submit.prevent="save" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Nama Goal</label>
            <input v-model="form.name" class="input-field" placeholder="Contoh: Dana Darurat" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Target (Rp)</label>
            <input v-model="form.target_amount" type="number" min="0.01" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah Saat Ini (Rp)</label>
            <input v-model="form.current_amount" type="number" min="0" class="input-field" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Target</label>
            <input v-model="form.target_date" type="date" class="input-field" required />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Prioritas</label>
              <select v-model="form.priority" class="input-field">
                <option value="low">Rendah</option>
                <option value="medium">Sedang</option>
                <option value="high">Tinggi</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
              <select v-model="form.status" class="input-field">
                <option value="active">Aktif</option>
                <option value="completed">Tercapai</option>
                <option value="cancelled">Dibatalkan</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Warna</label>
            <input v-model="form.color" type="color" class="w-12 h-8 rounded cursor-pointer" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Catatan</label>
            <textarea v-model="form.notes" class="input-field" rows="2"></textarea>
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
import { useGoalStore } from '../stores/goals'

const store = useGoalStore()
const showForm = ref(false)
const editing = ref(null)
const contribAmounts = reactive({})
const contribNotes = reactive({})

const form = reactive({
  name: '',
  target_amount: '',
  current_amount: '0',
  target_date: '',
  priority: 'medium',
  status: 'active',
  color: '#f59e0b',
  notes: '',
})

function fmt(n) {
  return Number(n).toLocaleString('id-ID')
}

function statusClass(s) {
  return s === 'completed' ? 'bg-green-100 text-green-700' : s === 'cancelled' ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700'
}

function statusLabel(s) {
  return s === 'completed' ? 'Tercapai' : s === 'cancelled' ? 'Dibatalkan' : 'Aktif'
}

function priorityClass(p) {
  return p === 'high' ? 'bg-red-100 text-red-700' : p === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-slate-100 text-slate-500'
}

function openForm(g = null) {
  editing.value = g
  if (g) {
    Object.assign(form, {
      name: g.name,
      target_amount: g.target_amount,
      current_amount: g.current_amount,
      target_date: g.target_date,
      priority: g.priority,
      status: g.status,
      color: g.color,
      notes: g.notes || '',
    })
  } else {
    form.name = ''
    form.target_amount = ''
    form.current_amount = '0'
    form.target_date = ''
    form.priority = 'medium'
    form.status = 'active'
    form.color = '#f59e0b'
    form.notes = ''
  }
  showForm.value = true
}

async function save() {
  const payload = {
    ...form,
    target_amount: parseFloat(form.target_amount),
    current_amount: parseFloat(form.current_amount || 0),
  }
  if (editing.value) {
    await store.update(editing.value.id, payload)
  } else {
    await store.create(payload)
  }
  showForm.value = false
  editing.value = null
  await store.fetch()
}

async function addContrib(goalId) {
  const amount = contribAmounts[goalId]
  if (!amount) return
  await store.addContribution(goalId, { amount: parseFloat(amount), date: new Date().toISOString().slice(0, 10), note: contribNotes[goalId] || '' })
  delete contribAmounts[goalId]
  delete contribNotes[goalId]
}

async function removeContrib(goalId, contribId) {
  if (confirm('Hapus kontribusi ini?')) {
    await store.removeContribution(goalId, contribId)
  }
}

onMounted(() => store.fetch())
</script>
