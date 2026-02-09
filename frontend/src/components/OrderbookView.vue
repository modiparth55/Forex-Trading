<template>
  <div class="card">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Orderbook</h2>
      <div class="flex items-center space-x-2">
        <select v-model="selectedSymbol" @change="loadOrderbook" class="text-sm border rounded px-2 py-1">
          <option value="BTC">BTC/USD</option>
          <option value="ETH">ETH/USD</option>
        </select>
        <button @click="loadOrderbook" class="text-blue-600 hover:text-blue-500">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <!-- Buy Orders -->
      <div>
        <h3 class="text-sm font-medium text-green-700 mb-2 flex items-center">
          <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
          Buy Orders
        </h3>
        <div class="bg-green-50 rounded-lg overflow-hidden">
          <div class="grid grid-cols-3 gap-2 p-2 text-xs font-medium text-gray-600 bg-green-100">
            <div>Price</div>
            <div>Amount</div>
            <div>Total</div>
          </div>
          <div class="max-h-64 overflow-y-auto">
            <div 
              v-for="order in orderbook?.buy_orders || []" 
              :key="order.id"
              class="grid grid-cols-3 gap-2 p-2 text-xs hover:bg-green-100 border-b border-green-200 last:border-b-0"
            >
              <div class="font-mono text-green-700">${{ formatPrice(order.price) }}</div>
              <div class="font-mono">{{ formatAmount(order.amount) }}</div>
              <div class="font-mono text-gray-600">${{ formatTotal(order.price, order.amount) }}</div>
            </div>
            <div v-if="!orderbook?.buy_orders?.length" class="p-4 text-center text-gray-500 text-sm">
              No buy orders
            </div>
          </div>
        </div>
      </div>

      <!-- Sell Orders -->
      <div>
        <h3 class="text-sm font-medium text-red-700 mb-2 flex items-center">
          <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
          Sell Orders
        </h3>
        <div class="bg-red-50 rounded-lg overflow-hidden">
          <div class="grid grid-cols-3 gap-2 p-2 text-xs font-medium text-gray-600 bg-red-100">
            <div>Price</div>
            <div>Amount</div>
            <div>Total</div>
          </div>
          <div class="max-h-64 overflow-y-auto">
            <div 
              v-for="order in orderbook?.sell_orders || []" 
              :key="order.id"
              class="grid grid-cols-3 gap-2 p-2 text-xs hover:bg-red-100 border-b border-red-200 last:border-b-0"
            >
              <div class="font-mono text-red-700">${{ formatPrice(order.price) }}</div>
              <div class="font-mono">{{ formatAmount(order.amount) }}</div>
              <div class="font-mono text-gray-600">${{ formatTotal(order.price, order.amount) }}</div>
            </div>
            <div v-if="!orderbook?.sell_orders?.length" class="p-4 text-center text-gray-500 text-sm">
              No sell orders
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'

const props = defineProps({
  symbol: {
    type: String,
    default: 'BTC'
  }
})

const emit = defineEmits(['refresh'])

const selectedSymbol = ref(props.symbol)
const orderbook = ref(null)
const loading = ref(false)

onMounted(() => {
  loadOrderbook()
})

watch(() => props.symbol, (newSymbol) => {
  selectedSymbol.value = newSymbol
  loadOrderbook()
})

const loadOrderbook = async () => {
  loading.value = true
  try {
    const response = await axios.get(`/api/orders?symbol=${selectedSymbol.value}`)
    orderbook.value = response.data
  } catch (error) {
    console.error('Failed to load orderbook:', error)
  } finally {
    loading.value = false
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

const formatTotal = (price, amount) => {
  const total = parseFloat(price) * parseFloat(amount)
  return total.toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}
</script>