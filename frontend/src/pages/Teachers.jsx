import { useEffect, useState } from 'react'
import api from '../api/axios'

export default function Teachers() {
  const [teachers, setTeachers] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    api.get('/api/teachers-with-users')
      .then((res) => setTeachers(res.data.data))
      .catch(() => setError('Failed to load teachers'))
      .finally(() => setLoading(false))
  }, [])

  return (
    <div className="page">
      <div className="page-header">
        <h1>Teachers</h1>
        <p>All teachers with their user information</p>
      </div>

      {error && <div className="alert alert-error">{error}</div>}
      {loading ? (
        <div className="loading">Loading...</div>
      ) : (
        <div className="table-wrapper">
          <table className="table">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>University</th>
                <th>Subject</th>
                <th>Gender</th>
                <th>Year Joined</th>
                <th>Phone</th>
              </tr>
            </thead>
            <tbody>
              {teachers.length === 0 ? (
                <tr><td colSpan={8} className="empty">No teachers found</td></tr>
              ) : teachers.map((t, i) => (
                <tr key={t.id}>
                  <td>{i + 1}</td>
                  <td>{t.first_name} {t.last_name}</td>
                  <td>{t.email}</td>
                  <td>{t.university_name}</td>
                  <td>{t.subject}</td>
                  <td className="capitalize">{t.gender}</td>
                  <td>{t.year_joined}</td>
                  <td>{t.phone}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  )
}
