<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-semibold">Kategori</h3>
      <button @click="openForm()" class="btn-primary text-sm">+ Kategori</button>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
      <div class="card">
        <h4 class="font-medium text-income mb-3">Kategori Pemasukan</h4>
        <div v-if="incomeCats.length" class="space-y-1">
          <div
            v-for="c in incomeCats"
            :key="c.id"
            class="flex items-center justify-between py-2 px-2 hover:bg-slate-50 rounded-lg"
          >
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold" :style="{ backgroundColor: c.color }">
                {{ c.name[0] }}
              </div>
              <span class="text-sm">{{ c.name }}</span>
            </div>
            <div class="flex gap-1">
              <button @click="openForm(c)" class="text-xs text-primary-600 hover:underline">Edit</button>
              <button @click="del(c.id)" class="text-xs text-red-500 hover:underline">Hapus</button>
            </div>
          </div>
        </div>
        <p v-else class="text-sm text-slate-400 text-center py-4">Belum ada</p>
      </div>

      <div class="card">
        <h4 class="font-medium text-expense mb-3">Kategori Pengeluaran</h4>
        <div v-if="expenseCats.length" class="space-y-1">
          <div
            v-for="c in expenseCats"
            :key="c.id"
            class="flex items-center justify-between py-2 px-2 hover:bg-slate-50 rounded-lg"
          >
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold" :style="{ backgroundColor: c.color }">
                {{ c.name[0] }}
              </div>
              <span class="text-sm">{{ c.name }}</span>
            </div>
            <div class="flex gap-1">
              <button @click="openForm(c)" class="text-xs text-primary-600 hover:underline">Edit</button>
              <button @click="del(c.id)" class="text-xs text-red-500 hover:underline">Hapus</button>
            </div>
          </div>
        </div>
        <p v-else class="text-sm text-slate-400 text-center py-4">Belum ada</p>
      </div>
    </div>

    <div v-if="showForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showForm = false">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-sm mx-4 p-6">
        <h3 class="text-lg font-semibold mb-4">{{ editing ? 'Edit' : 'Tambah' }} Kategori</h3>
        <form @submit.prevent="save" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Nama</label>
            <input v-model="form.name" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tipe</label>
            <select v-model="form.type" class="input-field" required>
              <option value="expense">Pengeluaran</option>
              <option value="income">Pemasukan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Warna</label>
            <input v-model="form.color" type="color" class="w-12 h-8 rounded cursor-pointer" />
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
import { ref, reactive, computed, onMounted } from 'vue'
import { useCategoryStore } from '../stores/categories'

const store = useCategoryStore()
const showForm = ref(false)
const editing = ref(null)

const form = reactive({ name: '', type: 'expense', color: '#6366f1', icon: 'tag' })

const incomeCats = computed(() => store.categories.filter(c => c.type === 'income'))
const expenseCats = computed(() => store.categories.filter(c => c.type === 'expense'))

function openForm(c = null) {
  editing.value = c
  if (c) {
    form.name = c.name
    form.type = c.type
    form.color = c.color
  } else {
    form.name = ''
    form.type = 'expense'
    form.color = '#6366f1'
  }
  showForm.value = true
}

async function save() {
  if (editing.value) {
    await store.update(editing.value.id, { ...form })
  } else {
    await store.create({ ...form })
  }
  showForm.value = false
  editing.value = null
}

async function del(id) {
  if (confirm('Hapus kategori ini?')) {
    await store.remove(id)
  }
}

onMounted(() => store.fetch())
</script>
