// src/pages/Registro.jsx
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../api/api'
import { useAuth } from '../context/AuthContext'

export default function Registro() {
  const navegar = useNavigate()
  const { login } = useAuth()

  const [nombre, setNombre] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')

  async function enviar(e) {
    e.preventDefault()
    setError('')

    // 1. registrar en la BD
    const r = await api.registrar(nombre, email, password)
    if (!r.ok) {
      setError(r.datos.error || (r.datos.errores && r.datos.errores[0]) || 'Error al registrarse')
      return
    }

    // 2. loguearlo automáticamente para entrar ya a tareas
    const rLogin = await login(email, password)
    if (rLogin.ok) {
      navegar('/tareas')
    } else {
      navegar('/login')   // cuenta creada pero algo falló en el login
    }
  }

  return (
    <main className="contenedor">
      <form className="glass tarjeta" onSubmit={enviar}>
        <h1 className="titulo">Crear Cuenta</h1>

        <label htmlFor="nombre">Nombre</label>
        <input id="nombre" type="text" value={nombre}
               onChange={(e) => setNombre(e.target.value)}
               placeholder="Tu nombre" required />

        <label htmlFor="remail">Correo</label>
        <input id="remail" type="email" value={email}
               onChange={(e) => setEmail(e.target.value)}
               placeholder="tu@correo.com" required />

        <label htmlFor="rpass">Contraseña</label>
        <input id="rpass" type="password" value={password}
               onChange={(e) => setPassword(e.target.value)}
               placeholder="Mínimo 6 caracteres" required minLength={6} />

        {error && <p className="error">{error}</p>}

        <button type="submit" className="btn btn-verde">Registrarme</button>

        <p className="pie">
          ¿Ya tienes cuenta? <Link to="/login">Inicia sesión</Link>
        </p>
      </form>
    </main>
  )
}