import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import api from '../api/axios'
import { useAuth } from '../context/AuthContext'

export default function Dashboard() {
  const { user } = useAuth()
  const [profile, setProfile] = useState(null)

  useEffect(() => {
    api.get('/api/profile').then((res) => setProfile(res.data.data)).catch(() => {})
  }, [])

  return (
    <div className="page">
      <div className="page-header">
        <h1>Dashboard</h1>
        <p>Welcome back, {user?.first_name} {user?.last_name}</p>
      </div>

      {profile && (
        <div className="card profile-card">
          <h3>Your Profile</h3>
          <div className="profile-grid">
            <div><span className="label">Email</span><span>{profile.email}</span></div>
            <div><span className="label">First Name</span><span>{profile.first_name}</span></div>
            <div><span className="label">Last Name</span><span>{profile.last_name}</span></div>
            <div><span className="label">Member Since</span><span>{new Date(profile.created_at).toLocaleDateString()}</span></div>
          </div>
        </div>
      )}

      <div className="dashboard-cards">
        <Link to="/users" className="dash-card">
          <div className="dash-icon">👥</div>
          <h3>Users</h3>
          <p>View all registered users</p>
        </Link>
        <Link to="/teachers" className="dash-card">
          <div className="dash-icon">🎓</div>
          <h3>Teachers</h3>
          <p>View all teachers with details</p>
        </Link>
        <Link to="/create-teacher" className="dash-card">
          <div className="dash-icon">➕</div>
          <h3>Add Teacher</h3>
          <p>Create a new teacher account</p>
        </Link>
      </div>
    </div>
  )
}
