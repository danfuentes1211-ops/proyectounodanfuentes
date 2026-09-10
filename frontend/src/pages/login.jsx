// src/pages/login.jsx
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

export default function Login() {
  const navegar = useNavigate()
  const { login } = useAuth()

  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')

  async function enviar(e) {
    e.preventDefault()
    setError('')

    const r = await login(email, password)

    if (r.ok) {
      navegar('/tareas')            // ← logueado, directo a tareas
    } else {
      setError(r.datos.error || 'No se pudo iniciar sesión')
    }
  }

  return (
    <main className="contenedor">
      <form className="glass tarjeta" onSubmit={enviar}>
        <h1 className="titulo">Iniciar Sesión</h1>

        <label htmlFor="email">Correo</label>
        <input id="email" type="email" value={email}
               onChange={(e) => setEmail(e.target.value)}
               placeholder="tu@correo.com" required />

        <label htmlFor="pass">Contraseña</label>
        <input id="pass" type="password" value={password}
               onChange={(e) => setPassword(e.target.value)}
               placeholder="******" required />

        {error && <p className="error">{error}</p>}

        <button type="submit" className="btn btn-verde">Entrar</button>

        <p className="pie">
          ¿No tienes cuenta? <Link to="/registro">Regístrate</Link>
        </p>
      </form>
    </main>
  )
}