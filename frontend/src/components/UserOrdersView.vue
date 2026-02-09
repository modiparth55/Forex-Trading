<template>
  <div class="card">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold text-gray-900">My Orders</h2>
      <button @click="loadOrders" class="text-blue-600 hover:text-blue-500">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
      </button>
    </div>

    <!-- Filter Tabs -->
    <div class="mb-4">
      <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
        <button
          v-for="status in statusFilters"
          :key="status.value"
          @click="selectedStatus = status.value"
          :class="[
            'px-3 py-1 text-sm font-medium rounded-md transition-colors',
            selectedStatus === status.value
              ? 'bg-white text-blue-600 shadow-sm'
              : 'text-gray-500 hover:text-gray-700'
          ]"
        >
          {{ status.label }}
        </button>
      </div>
    </div>

    <!-- Orders Table -->
    <div class="overflow-x-auto">
      <table class="table">
        <thead>
          <tr>
            <th>Symbol</th>
            <th>Side</th>
            <th>Price</th>
            <th>Amount</th>
            <th>Filled</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="order in filteredOrders" :key="order.id">
            <td class="font-medium">{{ order.symbol }}/USD</td>
            <td>
              <span :class="[
                'inline-flex items-center px-2 py-1 text-xs font-medium rounded-full',
                order.side === 'buy' 
                  ? 'bg-green-100 text-green-800' 
                  : 'bg-red-100 text-red-800'
              ]">
                {{ order.side.toUpperCase() }}
              </span>
            </td>
            <td class="font-mono">${{ formatPrice(order.price) }}</td>
            <td class="font-mono">{{ formatAmount(order.amount) }}</td>
            <td class="font-mono">{{ formatAmount(order.filled_amount) }}</td>
            <td>
              <span :class="[
                'inline-flex items-center px-2 py-1 text-xs font-medium rounded-full',
                getStatusClass(order.status)
              ]">
                {{ getStatusText(order.status) }}
              </span>
            </td>
            <td class="text-sm text-gray-500">{{ formatDate(order.created_at) }}</td>
            <td>
              <button
                v-if="order.status === 1"
                @click="cancelOrder(order.id)"
                :disabled="cancellingOrder === order.id"
                class="text-red-600 hover:text-red-800 text-sm font-medium"
              >
                {{ cancellingOrder === order.id ? 'Cancelling...' : 'Cancel' }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="!filteredOrders.length && !loading" class="text-center py-8 text-gray-500">
        No orders found
      </div>

      <div v-if="loading" class="text-center py-8 text-gray-500">
        Loading orders...
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const emit = defineEmits(['refresh'])

const orders = ref([])
const loading = ref(false)
const selectedStatus = ref('all')
const cancellingOrder = ref(null)

const statusFilters = [
  { value: 'all', label: 'All' },
  { value: '1', label: 'Open' },
  { value: '2', label: 'Filled' },
  { value: '3', label: 'Cancelled' }
]

onMounted(() => {
  loadOrders()
})

const filteredOrders = computed(() => {
  if (selectedStatus.value === 'all') {
    return orders.value
  }
  return orders.value.filter(order => order.status.toString() === selectedStatus.value)
})

const loadOrders = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/my-orders')
    orders.value = response.data
  } catch (error) {
    console.error('Failed to load orders:', error)
  } finally {
    loading.value = false
  }
}

const cancelOrder = async (orderId) => {
  cancellingOrder.value = orderId
  try {
    await axios.post(`/api/orders/${orderId}/cancel`)
    await loadOrders() // Refresh orders
    emit('refresh') // Notify parent to refresh data
  } catch (error) {
    console.error('Failed to cancel order:', error)
    alert('Failed to cancel order: ' + (error.response?.data?.message || error.message))
  } finally {
    cancellingOrder.value = null
  }
}

const getStatusClass = (status) => {
  switch (status) {
    case 1: return 'bg-yellow-100 text-yellow-800'
    case 2: return 'bg-green-100 text-green-800'
    case 3: return 'bg-gray-100 text-gray-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}

const getStatusText = (status) => {
  switch (status) {
    case 1: return 'Open'
    case 2: return 'Filled'
    case 3: return 'Cancelled'
    default: return 'Unknown'
  }
}

const formatPrice = (price) => {
  return parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const formatAmount = (amount) => {
  return parseFloat(amount).toFixed(8)
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>