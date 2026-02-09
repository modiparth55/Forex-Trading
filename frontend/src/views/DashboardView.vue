<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <h1 class="text-xl font-semibold text-gray-900">Forex Exchange</h1>
          <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-600">Welcome, {{ profile?.name }}</span>
            <button @click="handleLogout" class="btn btn-secondary text-sm">Logout</button>
          </div>
        </div>
      </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Order Form and Wallet -->
        <div class="lg:col-span-1 space-y-6">
          <!-- Order Form -->
          <OrderForm @order-placed="handleOrderPlaced" />
          
          <!-- Wallet Overview -->
          <WalletOverview :profile="profile" @refresh="loadProfile" />
        </div>

        <!-- Right Column: Orders and Orderbook -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Orderbook -->
          <OrderbookView :symbol="selectedSymbol" @refresh="loadOrderbook" />
          
          <!-- User Orders -->
          <UserOrdersView @refresh="loadUserOrders" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { authStore } from '../stores/auth'
import OrderForm from '../components/OrderForm.vue'
import WalletOverview from '../components/WalletOverview.vue'
import OrderbookView from '../components/OrderbookView.vue'
import UserOrdersView from '../components/UserOrdersView.vue'
import { setupEcho } from '../services/echo'
import axios from 'axios'

const router = useRouter()
const profile = ref(null)
const selectedSymbol = ref('BTC')

let echo = null

onMounted(async () => {
  await loadProfile()
  setupRealtime()
})

onUnmounted(() => {
  if (echo) {
    echo.disconnect()
  }
})

const loadProfile = async () => {
  try {
    const response = await axios.get('/api/profile')
    profile.value = response.data
  } catch (error) {
    console.error('Failed to load profile:', error)
  }
}

const loadOrderbook = async () => {
  // This will be handled by the OrderbookView component
}

const loadUserOrders = async () => {
  // This will be handled by the UserOrdersView component
}

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}

const handleOrderPlaced = () => {
  // Refresh profile and orderbook when order is placed
  loadProfile()
  loadOrderbook()
  loadUserOrders()
}

const setupRealtime = () => {
  if (!authStore.isAuthenticated()) return

  echo = setupEcho()
  const user = authStore.getUser()
  
  if (user && echo) {
    echo.private(`user.${user.id}`)
      .listen('.order.matched', (event) => {
        console.log('Order matched:', event)
        // Refresh data when order is matched
        loadProfile()
        loadOrderbook()
        loadUserOrders()
      })
  }
}
</script>