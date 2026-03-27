import { Link, useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

export default function Navbar() {
  const { user, logout, isAuth } = useAuth()
  const navigate = useNavigate()

  const handleLogout = () => {
    logout()
    navigate('/login')
  }

  return (
    <nav className="navbar">
      <div className="navbar-brand">
        <Link to="/">Teacher Portal</Link>
      </div>
      {isAuth && (
        <div className="navbar-links">
          <Link to="/dashboard">Dashboard</Link>
          <Link to="/users">Users</Link>
          <Link to="/teachers">Teachers</Link>
          <Link to="/create-teacher">Create Teacher</Link>
          <span className="navbar-user">Hi, {user?.first_name}</span>
          <button onClick={handleLogout} className="btn btn-outline">Logout</button>
        </div>
      )}
    </nav>
  )
}
