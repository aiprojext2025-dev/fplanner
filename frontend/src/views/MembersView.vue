<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-semibold">Anggota Keluarga</h3>
      <button @click="openForm()" class="btn-primary text-sm">+ Anggota</button>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
      <div
        v-for="m in store.members"
        :key="m.id"
        class="card flex items-center gap-4"
      >
        <div
          class="w-12 h-12 rounded-full flex items-center justify-center text-white text-lg font-bold flex-shrink-0"
          :style="{ backgroundColor: m.color }"
        >
          {{ m.name[0]?.toUpperCase() }}
        </div>
        <div class="flex-1 min-w-0">
          <p class="font-medium truncate">{{ m.name }}</p>
        </div>
        <div class="flex gap-1">
          <button @click="openForm(m)" class="text-xs text-primary-600 hover:underline">Edit</button>
          <button @click="del(m.id)" class="text-xs text-red-500 hover:underline">Hapus</button>
        </div>
      </div>
    </div>

    <p v-if="!store.members.length && !store.loading" class="text-center text-slate-400 py-12">
      Belum ada anggota. Tambahkan anggota keluarga!
    </p>

    <div v-if="showForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showForm = false">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-sm mx-4 p-6">
        <h3 class="text-lg font-semibold mb-4">{{ editing ? 'Edit' : 'Tambah' }} Anggota</h3>
        <form @submit.prevent="save" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Nama</label>
            <input v-model="form.name" class="input-field" required />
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
import { ref, reactive, onMounted } from 'vue'
import { useMemberStore } from '../stores/members'

const store = useMemberStore()
const showForm = ref(false)
const editing = ref(null)
const form = reactive({ name: '', color: '#6366f1' })

const colors = ['#6366f1', '#ec4899', '#f59e0b', '#22c55e', '#06b6d4', '#ef4444']

function openForm(m = null) {
  editing.value = m
  if (m) {
    form.name = m.name
    form.color = m.color
  } else {
    form.name = ''
    form.color = colors[Math.floor(Math.random() * colors.length)]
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
  if (confirm('Hapus anggota ini?')) {
    await store.remove(id)
  }
}

onMounted(() => store.fetch())
</script>
