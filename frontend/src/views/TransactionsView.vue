 <template>
  <div>
    <!-- Filters + Add button -->
    <div class="flex flex-col sm:flex-row gap-3 mb-6">
      <select v-model="filters.type" @change="load" class="input-field sm:w-40">
        <option value="">Semua Tipe</option>
        <option value="income">Pemasukan</option>
        <option value="expense">Pengeluaran</option>
      </select>
      <select v-model="filters.member_id" @change="load" class="input-field sm:w-40">
        <option value="">Semua Anggota</option>
        <option v-for="m in memberStore.members" :key="m.id" :value="m.id">{{ m.name }}</option>
      </select>
      <select v-model="filters.category_id" @change="load" class="input-field sm:w-40">
        <option value="">Semua Kategori</option>
        <option v-for="c in catStore.categories" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>
      <input
        v-model="filters.search"
        placeholder="Cari..."
        class="input-field sm:w-40"
        @input="load"
      />
      <input
        type="date"
        v-model="filters.start_date"
        class="input-field sm:w-36"
        @change="load"
      />
      <input
        type="date"
        v-model="filters.end_date"
        class="input-field sm:w-36"
        @change="load"
      />
      <button @click="openForm()" class="btn-primary sm:ml-auto whitespace-nowrap">
        + Transaksi
      </button>
    </div>

    <!-- Transaction list -->
    <div class="card overflow-hidden">
      <div v-if="store.transactions.length" class="divide-y divide-slate-100">
        <div
          v-for="t in store.transactions"
          :key="t.id"
          class="flex items-center justify-between py-3 px-4 hover:bg-slate-50"
        >
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold text-white"
              :style="{ backgroundColor: t.category?.color || '#6366f1' }"
            >
              {{ (t.category?.name || '?')[0] }}
            </div>
            <div>
              <p class="text-sm font-medium">{{ t.description || t.category?.name }}</p>
              <p class="text-xs text-slate-400">
                {{ t.member?.name }} &middot; {{ t.date }} &middot; {{ t.category?.name }}
              </p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <span
              class="text-sm font-semibold"
              :class="t.type === 'income' ? 'text-income' : 'text-expense'"
            >
              {{ t.type === 'income' ? '+' : '-' }}Rp {{ fmt(t.amount) }}
            </span>
            <button @click="openForm(t)" class="text-slate-400 hover:text-primary-600 text-xs">
              Edit
            </button>
            <button @click="del(t.id)" class="text-slate-400 hover:text-red-600 text-xs">
              Hapus
            </button>
          </div>
        </div>
      </div>
      <p v-else class="text-sm text-slate-400 text-center py-10">Belum ada transaksi</p>
    </div>

    <!-- Form Modal -->
    <div v-if="showForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showForm = false">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4 p-6">
        <h3 class="text-lg font-semibold mb-4">{{ editing ? 'Edit' : 'Tambah' }} Transaksi</h3>
        <form @submit.prevent="save" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tipe</label>
            <select v-model="form.type" class="input-field" required>
              <option value="expense">Pengeluaran</option>
              <option value="income">Pemasukan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah</label>
            <input v-model="form.amount" type="number" step="0.01" min="0.01" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
            <select v-model="form.category_id" class="input-field" required>
              <option value="">Pilih</option>
              <option v-for="c in filteredCategories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Anggota</label>
            <select v-model="form.member_id" class="input-field" required>
              <option value="">Pilih</option>
              <option v-for="m in memberStore.members" :key="m.id" :value="m.id">{{ m.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
            <input v-model="form.date" type="date" class="input-field" required />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Deskripsi</label>
            <input v-model="form.description" class="input-field" placeholder="Opsional" />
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
import { useTransactionStore } from '../stores/transactions'
import { useMemberStore } from '../stores/members'
import { useCategoryStore } from '../stores/categories'

const store = useTransactionStore()
const memberStore = useMemberStore()
const catStore = useCategoryStore()

const showForm = ref(false)
const editing = ref(null)

const filters = reactive({
  type: '',
  member_id: '',
  category_id: '',
  start_date: '',
  end_date: '',
  search: '',
})

const form = reactive({
  type: 'expense',
  amount: '',
  category_id: '',
  member_id: '',
  date: new Date().toISOString().slice(0, 10),
  description: '',
})

const filteredCategories = computed(() =>
  catStore.categories.filter(c => c.type === form.type)
)

function fmt(n) {
  return Number(n).toLocaleString('id-ID')
}

function openForm(t = null) {
  editing.value = t
  if (t) {
    Object.assign(form, {
      type: t.type,
      amount: t.amount,
      category_id: t.category_id,
      member_id: t.member_id,
      date: t.date,
      description: t.description || '',
    })
  } else {
    form.type = 'expense'
    form.amount = ''
    form.category_id = ''
    form.member_id = memberStore.members[0]?.id || ''
    form.date = new Date().toISOString().slice(0, 10)
    form.description = ''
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
  await load()
}

async function del(id) {
  if (confirm('Hapus transaksi ini?')) {
    await store.remove(id)
    await load()
  }
}

async function load() {
  const params = {}
  if (filters.type) params.type = filters.type
  if (filters.member_id) params.member_id = filters.member_id
  if (filters.category_id) params.category_id = filters.category_id
  if (filters.start_date) params.start_date = filters.start_date
  if (filters.end_date) params.end_date = filters.end_date
  if (filters.search) params.search = filters.search
  await store.fetch(params)
}

onMounted(async () => {
  await Promise.all([memberStore.fetch(), catStore.fetch()])
  await load()
})
</script>
