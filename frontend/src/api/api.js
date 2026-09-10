// src/api/api.js

const BASE_URL = 'http://localhost:8000';

// petición genérica a la API
async function pedir(ruta, metodo = 'GET', datos = null) {
  const respuesta = await fetch(BASE_URL + ruta, {
    method: metodo,
    headers: { 'Content-Type': 'application/json' },
    credentials: 'include',   // ⬅ CLAVE: envía/recibe la cookie PHPSESSID
    body: datos ? JSON.stringify(datos) : null,
  });

  const json = await respuesta.json();
  return { ok: respuesta.ok, status: respuesta.status, datos: json };
}

export const api = {
  registrar: (nombre, email, password) =>
    pedir('/api/register', 'POST', { nombre, email, password }),

  login: (email, password) =>
    pedir('/api/login', 'POST', { email, password }),

  listarTareas: () => pedir('/api/tareas'),

  crearTarea: (titulo, descripcion) =>
    pedir('/api/tareas', 'POST', { titulo, descripcion }),

  actualizarTarea: (id, titulo, descripcion) =>
    pedir(`/api/tareas/${id}`, 'PUT', { titulo, descripcion }),

  eliminarTarea: (id) => pedir(`/api/tareas/${id}`, 'DELETE'),
};