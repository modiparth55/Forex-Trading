<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          {{ isLogin ? 'Sign in to your account' : 'Create your account' }}
        </h2>
      </div>
      <form class="mt-8 space-y-6" @submit.prevent="handleSubmit">
        <div class="rounded-md shadow-sm -space-y-px">
          <div v-if="!isLogin">
            <label class="label">Name</label>
            <input 
              v-model="form.name" 
              type="text" 
              class="input"
              placeholder="Full Name"
              required
            />
          </div>
          <div class="mt-4">
            <label class="label">Email</label>
            <input 
              v-model="form.email" 
              type="email" 
              class="input"
              placeholder="Email address"
              required
            />
          </div>
          <div class="mt-4">
            <label class="label">Password</label>
            <input 
              v-model="form.password" 
              type="password" 
              class="input"
              placeholder="Password"
              required
            />
          </div>
        </div>

        <div v-if="error" class="text-red-600 text-sm text-center">
          {{ error }}
        </div>

        <div>
          <button 
            type="submit" 
            class="group relative w-full btn btn-primary"
            :disabled="loading"
          >
            <span v-if="loading">Loading...</span>
            <span v-else>{{ isLogin ? 'Sign in' : 'Register' }}</span>
          </button>
        </div>

        <div class="text-center">
          <button 
            type="button"
            @click="isLogin = !isLogin"
            class="text-blue-600 hover:text-blue-500"
          >
            {{ isLogin ? 'Need an account? Register' : 'Already have an account? Sign in' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { authStore } from '../stores/auth'

const router = useRouter()
const isLogin = ref(true)
const loading = ref(false)
const error = ref('')

const form = reactive({
  name: '',
  email: '',
  password: ''
})

const handleSubmit = async () => {
  loading.value = true
  error.value = ''

  try {
    let result
    if (isLogin.value) {
      result = await authStore.login(form.email, form.password)
    } else {
      result = await authStore.register(form.name, form.email, form.password)
    }

    if (result.success) {
      router.push('/dashboard')
    } else {
      error.value = result.error
    }
  } catch (err) {
    error.value = 'An unexpected error occurred'
  } finally {
    loading.value = false
  }
}
</script>