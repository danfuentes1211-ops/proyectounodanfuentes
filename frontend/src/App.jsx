// src/App.jsx
import { Routes, Route } from 'react-router-dom'
import RutaProtegida from './components/RutaProtegida'
import Login from './pages/login'
import Registro from './pages/Registro'
import Tareas from './pages/Tareas'

function App() {
  return (
    <Routes>
      <Route path="/" element={<Login />} />
      <Route path="/registro" element={<Registro />} />
      <Route path="/login" element={<Login />} />
      <Route
        path="/tareas"
        element={
          <RutaProtegida>
            <Tareas />
          </RutaProtegida>
        }
      />
    </Routes>
  )
}

export default App