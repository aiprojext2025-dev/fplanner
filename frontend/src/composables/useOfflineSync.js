import { ref, onMounted } from 'vue'
import db from '../services/db'
import api from '../services/api'

const isOnline = ref(navigator.onLine)
const isSyncing = ref(false)
const pendingCount = ref(0)

export function useOfflineSync() {
  onMounted(() => {
    window.addEventListener('online', () => {
      isOnline.value = true
      syncPending()
    })
    window.addEventListener('offline', () => {
      isOnline.value = false
    })
    updatePendingCount()
  })

  async function updatePendingCount() {
    pendingCount.value = await db.sync_queue.count()
  }

  async function saveToLocal(storeName, items) {
    await db[storeName].clear()
    await db[storeName].bulkPut(items)
  }

  async function getFromLocal(storeName) {
    return await db[storeName].toArray()
  }

  async function queueAction(endpoint, method, data) {
    await db.sync_queue.add({
      endpoint,
      method,
      data,
      timestamp: new Date().toISOString(),
    })
    await updatePendingCount()
  }

  async function syncPending() {
    if (!isOnline.value || isSyncing.value) return
    isSyncing.value = true

    const queue = await db.sync_queue.orderBy('id').toArray()

    for (const item of queue) {
      try {
        await api({
          method: item.method,
          url: item.endpoint,
          data: item.data,
        })
        await db.sync_queue.delete(item.id)
      } catch (err) {
        console.error('Sync failed for:', item.endpoint, err)
      }
    }

    await updatePendingCount()
    isSyncing.value = false
  }

  return {
    isOnline,
    isSyncing,
    pendingCount,
    saveToLocal,
    getFromLocal,
    queueAction,
    syncPending,
    updatePendingCount,
  }
}
