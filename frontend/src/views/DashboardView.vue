 <template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <div>
        <p class="text-sm text-slate-500">Ringkasan Bulanan</p>
      </div>
      <input
        type="month"
        v-model="selectedMonth"
        class="input-field w-auto"
        @change="loadData"
      />
    </div>

    <div v-if="overview" class="space-y-6">
      <!-- Summary Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card">
          <p class="text-xs text-slate-500 mb-1">Pemasukan</p>
          <p class="text-xl font-bold text-income">Rp {{ fmt(overview.total_income) }}</p>
        </div>
        <div class="card">
          <p class="text-xs text-slate-500 mb-1">Pengeluaran</p>
          <p class="text-xl font-bold text-expense">Rp {{ fmt(overview.total_expense) }}</p>
        </div>
        <div class="card">
          <p class="text-xs text-slate-500 mb-1">Saldo</p>
          <p class="text-xl font-bold" :class="overview.balance >= 0 ? 'text-income' : 'text-expense'">
            Rp {{ fmt(overview.balance) }}
          </p>
        </div>
        <div class="card">
          <p class="text-xs text-slate-500 mb-1">Budget Bulan Ini</p>
          <p class="text-xl font-bold text-primary-600">Rp {{ fmt(overview.budget_total) }}</p>
        </div>
      </div>

      <!-- Transactions + Goals -->
      <div class="grid lg:grid-cols-2 gap-6">
        <!-- Recent Transactions -->
        <div class="card">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold">Transaksi Terbaru</h3>
            <router-link to="/transactions" class="text-xs text-primary-600 hover:underline">Lihat Semua</router-link>
          </div>
          <div v-if="overview.recent_transactions.length" class="space-y-2">
            <div
              v-for="t in overview.recent_transactions"
              :key="t.id"
              class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0"
            >
              <div class="flex items-center gap-3">
                <div
                  class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white"
                  :style="{ backgroundColor: t.category_color }"
                >
                  {{ t.category_name[0] }}
                </div>
                <div>
                  <p class="text-sm font-medium">{{ t.description || t.category_name }}</p>
                  <p class="text-xs text-slate-400">{{ t.member_name }} &middot; {{ t.date }}</p>
                </div>
              </div>
              <span
                class="text-sm font-semibold"
                :class="t.type === 'income' ? 'text-income' : 'text-expense'"
              >
                {{ t.type === 'income' ? '+' : '-' }}Rp {{ fmt(t.amount) }}
              </span>
            </div>
          </div>
          <p v-else class="text-sm text-slate-400 text-center py-6">Belum ada transaksi</p>
        </div>

        <!-- Goals Progress -->
        <div class="card">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold">Progress Goals</h3>
            <router-link to="/goals" class="text-xs text-primary-600 hover:underline">Lihat Semua</router-link>
          </div>
          <div v-if="overview.goals_progress.length" class="space-y-4">
            <div v-for="g in overview.goals_progress" :key="g.id">
              <div class="flex justify-between text-sm mb-1">
                <span>{{ g.name }}</span>
                <span class="text-slate-500">{{ g.percentage }}%</span>
              </div>
              <div class="w-full bg-slate-200 rounded-full h-2.5">
                <div
                  class="h-2.5 rounded-full transition-all"
                  :style="{ width: g.percentage + '%', backgroundColor: g.color }"
                />
              </div>
              <div class="flex justify-between text-xs text-slate-400 mt-1">
                <span>Rp {{ fmt(g.current) }}</span>
                <span>Rp {{ fmt(g.target) }}</span>
              </div>
            </div>
          </div>
          <p v-else class="text-sm text-slate-400 text-center py-6">Belum ada goals</p>
        </div>
      </div>
    </div>

    <div v-else class="text-center text-slate-400 py-12">Memuat data...</div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useDashboardStore } from '../stores/dashboard'

const dashboard = useDashboardStore()
const selectedMonth = ref(new Date().toISOString().slice(0, 7))

const overview = ref(null)

function fmt(n) {
  return Number(n).toLocaleString('id-ID')
}

async function loadData() {
  await dashboard.fetchOverview(selectedMonth.value)
  overview.value = dashboard.overview
}

onMounted(loadData)
</script>
