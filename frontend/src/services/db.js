import Dexie from 'dexie'

const db = new Dexie('FinancialPlannerDB')

db.version(1).stores({
  members: 'id, name',
  categories: 'id, type, name, parent_id',
  transactions: 'id, member_id, category_id, type, date, amount',
  budgets: 'id, category_id, month',
  financial_goals: 'id, status, target_date',
  goal_contributions: 'id, financial_goal_id, date',
  sync_queue: '++id, endpoint, method, data, timestamp',
})

export default db
