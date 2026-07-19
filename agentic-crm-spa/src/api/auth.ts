import client from './client'

export interface LoginPayload {
  email: string
  password: string
}

export interface AuthResponse {
  user: {
    id: number
    name: string
    email: string
    avatar: string | null
    is_active: boolean
    department: string | null
    timezone: string
  }
  token: string
  roles: string[]
  permissions: string[]
}

export const authApi = {
  login: (data: LoginPayload) =>
    client.post<AuthResponse>('/auth/login', data).then((r) => r.data),

  logout: () => client.post('/auth/logout'),

  me: () => client.get<AuthResponse>('/auth/me').then((r) => r.data),
}
