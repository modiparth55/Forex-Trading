<template>
  <div class="card">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Place Order</h2>
    
    <form @submit.prevent="submitOrder" class="space-y-4">
      <!-- Symbol Selection -->
      <div>
        <label class="label">Symbol</label>
        <select v-model="form.symbol" class="input">
          <option value="BTC">BTC/USD</option>
          <option value="ETH">ETH/USD</option>
        </select>
      </div>

      <!-- Side Selection -->
      <div>
        <label class="label">Side</label>
        <div class="grid grid-cols-2 gap-2">
          <button
            type="button"
            @click="form.side = 'buy'"
            :class="[
              'btn',
              form.side === 'buy' ? 'btn-success' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
            ]"
          >
            Buy
          </button>
          <button
            type="button"
            @click="form.side = 'sell'"
            :class="[
              'btn',
              form.side === 'sell' ? 'btn-danger' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
            ]"
          >
            Sell
          </button>
        </div>
      </div>

      <!-- Price -->
      <div>
        <label class="label">Price (USD)</label>
        <input
          v-model="form.price"
          type="number"
          step="0.01"
          min="0.01"
          class="input"
          placeholder="Enter price"
          required
        />
      </div>

      <!-- Amount -->
      <div>
        <label class="label">Amount ({{ form.symbol }})</label>
        <input
          v-model="form.amount"
          type="number"
          step="0.00000001"
          min="0.00000001"
          class="input"
          placeholder="Enter amount"
          required
        />
      </div>

      <!-- Total Preview -->
      <div v-if="totalValue" class="bg-gray-50 p-3 rounded-md">
        <div class="text-sm text-gray-600">
          Total: ${{ totalValue }}
        </div>
        <div v-if="commission" class="text-sm text-gray-500">
          Est. Commission: ${{ commission }}
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="error" class="text-red-600 text-sm">
        {{ error }}
      </div>

      <!-- Submit Button -->
      <button
        type="submit"
        class="w-full btn btn-primary"
        :disabled="loading || !form.symbol || !form.side || !form.price || !form.amount"
      >
        <span v-if="loading">Placing Order...</span>
        <span v-else>Place {{ form.side === 'buy' ? 'Buy' : 'Sell' }} Order</span>
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue'
import axios from 'axios'

const emit = defineEmits(['order-placed'])

const loading = ref(false)
const error = ref('')

const form = reactive({
  symbol: 'BTC',
  side: 'buy',
  price: '',
  amount: ''
})

// Computed properties
const totalValue = computed(() => {
  if (!form.price || !form.amount) return null
  const total = parseFloat(form.price) * parseFloat(form.amount)
  return total.toFixed(2)
})

const commission = computed(() => {
  if (!totalValue.value) return null
  const commissionAmount = parseFloat(totalValue.value) * 0.015
  return commissionAmount.toFixed(2)
})

// Reset form when side changes
watch(() => form.side, () => {
  error.value = ''
})

const submitOrder = async () => {
  loading.value = true
  error.value = ''

  try {
    const response = await axios.post('/api/orders', {
      symbol: form.symbol,
      side: form.side,
      price: parseFloat(form.price),
      amount: parseFloat(form.amount)
    })

    // Reset form
    form.price = ''
    form.amount = ''
    
    // Emit success event
    emit('order-placed', response.data.order)
    
  } catch (err) {
    if (err.response?.data?.errors) {
      error.value = Object.values(err.response.data.errors).flat().join(', ')
    } else {
      error.value = err.response?.data?.message || 'Failed to place order'
    }
  } finally {
    loading.value = false
  }
}
</script>