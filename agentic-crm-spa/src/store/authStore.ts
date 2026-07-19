import { create } from 'zustand'
import { authApi, type AuthResponse } from '@/api/auth'

interface AuthState {
  user: AuthResponse['user'] | null
  roles: string[]
  permissions: string[]
  token: string | null
  loading: boolean
  login: (email: string, password: string) => Promise<void>
  logout: () => Promise<void>
  fetchUser: () => Promise<void>
}

export const useAuthStore = create<AuthState>((set) => ({
  user: null,
  roles: [],
  permissions: [],
  token: localStorage.getItem('token'),
  loading: false,

  login: async (email, password) => {
    const res = await authApi.login({ email, password })
    localStorage.setItem('token', res.token)
    set({
      user: res.user,
      roles: res.roles,
      permissions: res.permissions,
      token: res.token,
    })
  },

  logout: async () => {
    try {
      await authApi.logout()
    } finally {
      localStorage.removeItem('token')
      set({ user: null, roles: [], permissions: [], token: null })
    }
  },

  fetchUser: async () => {
    const token = localStorage.getItem('token')
    if (!token) return

    set({ loading: true })
    try {
      const res = await authApi.me()
      set({
        user: res.user,
        roles: res.roles,
        permissions: res.permissions,
        token: res.token,
        loading: false,
      })
    } catch {
      localStorage.removeItem('token')
      set({ user: null, roles: [], permissions: [], token: null, loading: false })
    }
  },
}))
