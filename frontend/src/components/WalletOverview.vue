<template>
  <div class="card">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Wallet</h2>
      <button @click="$emit('refresh')" class="text-blue-600 hover:text-blue-500">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
      </button>
    </div>

    <!-- USD Balance -->
    <div class="mb-6">
      <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="text-sm text-green-600 font-medium">USD Balance</div>
        <div class="text-2xl font-bold text-green-700">
          ${{ formatBalance(profile?.usd_balance) }}
        </div>
      </div>
    </div>

    <!-- Asset Balances -->
    <div class="space-y-3">
      <h3 class="text-sm font-medium text-gray-700">Assets</h3>
      
      <div v-if="!profile?.assets || profile.assets.length === 0" class="text-sm text-gray-500 italic">
        No assets yet
      </div>
      
      <div 
        v-for="asset in profile?.assets" 
        :key="asset.symbol"
        class="bg-gray-50 border border-gray-200 rounded-lg p-3"
      >
        <div class="flex justify-between items-center">
          <div>
            <div class="font-medium text-gray-900">{{ asset.symbol }}</div>
            <div class="text-xs text-gray-500">Available</div>
          </div>
          <div class="text-right">
            <div class="font-medium text-gray-900">
              {{ formatAssetAmount(asset.available_amount) }}
            </div>
            <div v-if="parseFloat(asset.locked_amount) > 0" class="text-xs text-red-600">
              {{ formatAssetAmount(asset.locked_amount) }} locked
            </div>
          </div>
        </div>
      </div>

      <!-- Placeholder Assets for Demo -->
      <div 
        v-for="symbol in ['BTC', 'ETH']" 
        :key="symbol"
        v-if="!hasAsset(symbol)"
        class="bg-gray-50 border border-gray-200 rounded-lg p-3 opacity-60"
      >
        <div class="flex justify-between items-center">
          <div>
            <div class="font-medium text-gray-900">{{ symbol }}</div>
            <div class="text-xs text-gray-500">Available</div>
          </div>
          <div class="text-right">
            <div class="font-medium text-gray-500">0.00000000</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  profile: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['refresh'])

const formatBalance = (balance) => {
  if (!balance) return '0.00'
  return parseFloat(balance).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

const formatAssetAmount = (amount) => {
  if (!amount) return '0.00000000'
  return parseFloat(amount).toFixed(8)
}

const hasAsset = (symbol) => {
  return props.profile?.assets?.some(asset => asset.symbol === symbol)
}
</script>