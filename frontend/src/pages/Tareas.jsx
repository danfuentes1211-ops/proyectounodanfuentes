// src/pages/Tareas.jsx
import { useEffect, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { api } from '../api/api'
import { useAuth } from '../context/AuthContext'

export default function Tareas() {
  const navegar = useNavigate()
  const { usuario, logout } = useAuth()

  const [tareas, setTareas] = useState([])

  // datos del formulario
  const [titulo, setTitulo] = useState('')
  const [descripcion, setDescripcion] = useState('')

  // null = estamos CREANDO | número = estamos EDITANDO esa tarea
  const [editandoId, setEditandoId] = useState(null)
  const [error, setError] = useState('')

  // cargar las tareas apenas entra a la página
  useEffect(() => {
    cargar()
  }, [])

  async function cargar() {
    const r = await api.listarTareas()
    if (r.status === 401) {          // la sesión expiró en el servidor
      logout()
      navegar('/login')
      return
    }
    setTareas(r.datos)               // array que viene de PostgreSQL
  }

  // un solo formulario para CREAR y ACTUALIZAR
  async function guardar(e) {
    e.preventDefault()
    setError('')

    const r = editandoId === null
      ? await api.crearTarea(titulo, descripcion)
      : await api.actualizarTarea(editandoId, titulo, descripcion)

    if (!r.ok) {
      setError(r.datos.error || (r.datos.errores && r.datos.errores[0]) || 'Error')
      return
    }

    limpiarFormulario()
    cargar()                          // refresca desde la BD
  }

  function empezarEditar(tarea) {
    setEditandoId(tarea.id)
    setTitulo(tarea.titulo)
    setDescripcion(tarea.descripcion || '')
  }

  function limpiarFormulario() {
    setEditandoId(null)
    setTitulo('')
    setDescripcion('')
    setError('')
  }

  async function eliminar(id) {
    const r = await api.eliminarTarea(id)
    if (r.ok) cargar()
  }

  async function salir() {
    logout()
    navegar('/login')
  }

  return (
    <main className="contenedor">
      <header className="barra">
        <h1 className="titulo">Mis Tareas</h1>
        <div>
          <span className="saludo">Hola, {usuario?.nombre}</span>
          <button className="btn btn-fantasma" onClick={salir}>Salir</button>
        </div>
      </header>

      {/* CREAR / ACTUALIZAR */}
      <form className="glass tarjeta-form" onSubmit={guardar}>
        <h2>{editandoId ? 'Editar tarea' : 'Nueva tarea'}</h2>

        <label htmlFor="titulo">Título</label>
        <input id="titulo" type="text" value={titulo}
               onChange={(e) => setTitulo(e.target.value)}
               placeholder="¿Qué vas a hacer?" required />

        <label htmlFor="descr">Descripción</label>
        <textarea id="descr" value={descripcion}
                  onChange={(e) => setDescripcion(e.target.value)}
                  placeholder="Detalles (opcional)" />

        {error && <p className="error">{error}</p>}

        <div className="fila">
          <button type="submit" className="btn btn-verde">
            {editandoId ? 'Actualizar' : 'Crear'}
          </button>
          {editandoId && (
            <button type="button" className="btn btn-fantasma" onClick={limpiarFormulario}>
              Cancelar
            </button>
          )}
        </div>
      </form>

      {/* LISTA */}
      <section className="lista">
        {tareas.length === 0 && (
          <p className="vacio">No hay tareas todavía. ¡Crea la primera!</p>
        )}

        {tareas.map((t) => (
          <article key={t.id} className="glass tarea">
            <div>
              <h3>{t.titulo}</h3>
              <p>{t.descripcion}</p>
            </div>
            <div className="acciones">
              <button className="btn btn-verde"
                      onClick={() => empezarEditar(t)}>
                Actualizar
              </button>
              <button className="btn btn-rojo"
                      onClick={() => eliminar(t.id)}>
                Eliminar
              </button>
            </div>
          </article>
        ))}
      </section>
    </main>
  )
}