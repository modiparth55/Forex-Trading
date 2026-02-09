import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import { authStore } from '../stores/auth'

window.Pusher = Pusher

let echo = null

export const setupEcho = () => {
  if (!authStore.isAuthenticated()) {
    return null
  }

  if (echo) {
    echo.disconnect()
  }

  echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY || 'your_app_key',
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER || 'mt1',
    forceTLS: true,
    authEndpoint: 'http://localhost:8000/broadcasting/auth',
    auth: {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
      },
    },
  })

  return echo
}

export const disconnectEcho = () => {
  if (echo) {
    echo.disconnect()
    echo = null
  }
}

export { echo }