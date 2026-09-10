// src/context/AuthContext.jsx
import { createContext, useContext, useState } from 'react'
import { api } from '../api/api'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {

  // null = nadie logueado | { nombre: 'David' } = logueado
  // useState con función = se lee UNA vez al cargar la página
  const [usuario, setUsuario] = useState(() => {
    const guardado = localStorage.getItem('logueado')
    return guardado ? JSON.parse(guardado) : null
  })

  async function login(email, password) {
    const r = await api.login(email, password)

    if (r.ok) {
      // el backend responde "Bienvenido David" → sacamos el nombre
      const nuevoUsuario = {
        nombre: r.datos.mensaje.replace('Bienvenido ', '')
      }
      setUsuario(nuevoUsuario)
      // para sobrevivir al F5 (recargar página)
      localStorage.setItem('logueado', JSON.stringify(nuevoUsuario))
    }
    return r
  }

  function logout() {
    setUsuario(null)
    localStorage.removeItem('logueado')
  }

  return (
    <AuthContext.Provider value={{ usuario, login, logout }}>
      {children}
    </AuthContext.Provider>
  )
}

// hook para usar en cualquier página: const { usuario, login } = useAuth()
export function useAuth() {
  return useContext(AuthContext)
}