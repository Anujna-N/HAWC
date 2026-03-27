import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import api from '../api/axios'

const initialForm = {
  // User fields
  email: '', first_name: '', last_name: '', password: '',
  // Teacher fields
  university_name: '', gender: '', year_joined: '', subject: '', phone: '',
}

export default function CreateTeacher() {
  const navigate = useNavigate()
  const [form, setForm] = useState(initialForm)
  const [error, setError] = useState('')
  const [fieldErrors, setFieldErrors] = useState({})
  const [success, setSuccess] = useState('')
  const [loading, setLoading] = useState(false)

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value })
    setFieldErrors({ ...fieldErrors, [e.target.name]: '' })
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setFieldErrors({})
    setSuccess('')
    setLoading(true)
    try {
      const res = await api.post('/api/teachers/create-with-user', form)
      setSuccess(`Teacher created! User ID: ${res.data.user_id}, Teacher ID: ${res.data.teacher_id}`)
      setForm(initialForm)
      setTimeout(() => navigate('/teachers'), 2000)
    } catch (err) {
      const data = err.response?.data
      if (data?.errors) setFieldErrors(data.errors)
      else setError(data?.message || 'Failed to create teacher')
    } finally {
      setLoading(false)
    }
  }

  const field = (name, label, type = 'text', extra = {}) => (
    <div className="form-group">
      <label>{label}</label>
      <input type={type} name={name} value={form[name]} onChange={handleChange} {...extra} />
      {fieldErrors[name] && <span className="field-error">{fieldErrors[name]}</span>}
    </div>
  )

  return (
    <div className="page">
      <div className="page-header">
        <h1>Create Teacher</h1>
        <p>Creates a user account and teacher profile in one transaction</p>
      </div>

      {error && <div className="alert alert-error">{error}</div>}
      {success && <div className="alert alert-success">{success}</div>}

      <div className="card">
        <form onSubmit={handleSubmit}>
          <h3 className="section-title">Account Information</h3>
          <div className="form-row">
            {field('first_name', 'First Name', 'text', { required: true })}
            {field('last_name', 'Last Name', 'text', { required: true })}
          </div>
          {field('email', 'Email', 'email', { required: true })}
          {field('password', 'Password', 'password', { required: true, placeholder: 'Min 6 characters' })}

          <h3 className="section-title">Teacher Information</h3>
          {field('university_name', 'University Name', 'text', { required: true })}
          <div className="form-row">
            <div className="form-group">
              <label>Gender</label>
              <select name="gender" value={form.gender} onChange={handleChange} required>
                <option value="">Select gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
              {fieldErrors.gender && <span className="field-error">{fieldErrors.gender}</span>}
            </div>
            {field('year_joined', 'Year Joined', 'number', { required: true, min: 1900, max: new Date().getFullYear() })}
          </div>
          <div className="form-row">
            {field('subject', 'Subject', 'text', { required: true })}
            {field('phone', 'Phone', 'tel', { required: true })}
          </div>

          <div className="form-actions">
            <button type="button" className="btn btn-outline" onClick={() => navigate('/teachers')}>Cancel</button>
            <button type="submit" className="btn btn-primary" disabled={loading}>
              {loading ? 'Creating...' : 'Create Teacher'}
            </button>
          </div>
        </form>
      </div>
    </div>
  )
}
