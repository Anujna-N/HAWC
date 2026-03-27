# Teacher Portal — Full-Stack App (CodeIgniter 4 + React + MySQL + JWT)

## Project Structure

```
├── backend/                  # CodeIgniter 4 REST API
│   ├── app/
│   │   ├── Config/           # App, Database, Filters, JWT, Routes
│   │   ├── Controllers/      # AuthController, UserController, TeacherController
│   │   ├── Filters/          # JWTFilter, CorsFilter
│   │   ├── Libraries/        # JWTHelper (custom HS256 implementation)
│   │   ├── Models/           # UserModel, TeacherModel
│   │   └── Database/
│   │       ├── Migrations/   # Table creation migrations
│   │       └── Seeds/        # Sample data seeder
│   ├── database.sql          # SQL export (alternative to migrations)
│   └── .env.example
│
└── frontend/                 # React + Vite
    ├── src/
    │   ├── api/              # Axios instance with JWT interceptor
    │   ├── context/          # AuthContext (token + user state)
    │   ├── components/       # Navbar, ProtectedRoute
    │   └── pages/            # Login, Register, Dashboard, Users, Teachers, CreateTeacher
    └── .env.example
```

---

## Setup — Backend

### 1. Install dependencies
```bash
cd backend
composer install
```

### 2. Configure environment
```bash
cp .env.example .env
```
Edit `.env`:
```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = teacher_portal
database.default.username = root
database.default.password = your_password
database.default.DBDriver = MySQLi

JWT_SECRET = your-super-secret-jwt-key-change-in-production
```

### 3. Create the database
```sql
CREATE DATABASE teacher_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 4. Run migrations
```bash
php spark migrate
```

### 5. (Optional) Seed sample data
```bash
php spark db:seed InitialSeeder
```
Or import `database.sql` directly.

### 6. Start the server
```bash
php spark serve
```
API runs at: `http://localhost:8080`

---

## Setup — Frontend

### 1. Install dependencies
```bash
cd frontend
npm install
```

### 2. Configure environment
```bash
cp .env.example .env
```
`.env` is already set to `VITE_API_BASE_URL=http://localhost:8080`

### 3. Start the dev server
```bash
npm run dev
```
App runs at: `http://localhost:5173`

---

## Test Credentials

| Email           | Password    |
|-----------------|-------------|
| admin@test.com  | password123 |
| jane@test.com   | password123 |

---

## API Reference

### Public

**POST /api/register**
```json
// Request
{ "email": "user@test.com", "first_name": "John", "last_name": "Doe", "password": "secret123" }

// Response 201
{ "status": true, "message": "User registered successfully" }
```

**POST /api/login**
```json
// Request
{ "email": "admin@test.com", "password": "password123" }

// Response 200
{ "status": true, "token": "eyJ...", "user": { "id": 1, "email": "admin@test.com", ... } }
```

### Protected (Authorization: Bearer <token>)

**GET /api/profile**
```json
{ "status": true, "data": { "id": 1, "email": "admin@test.com", "first_name": "Admin", ... } }
```

**GET /api/users**
```json
{ "status": true, "data": [ { "id": 1, "email": "...", "first_name": "...", ... } ] }
```

**GET /api/teachers**
```json
{ "status": true, "data": [ { "id": 1, "user_id": 1, "university_name": "MIT", ... } ] }
```

**GET /api/teachers-with-users**
```json
{ "status": true, "data": [ { "id": 1, "email": "admin@test.com", "first_name": "Admin", "university_name": "MIT", ... } ] }
```

**POST /api/teachers/create-with-user**
```json
// Request
{
  "email": "teacher@test.com", "first_name": "Alice", "last_name": "Smith", "password": "pass123",
  "university_name": "Harvard", "gender": "female", "year_joined": 2021, "subject": "Physics", "phone": "555-0200"
}

// Response 201
{ "status": true, "message": "Teacher and user created successfully", "user_id": 3, "teacher_id": 3 }
```

---

## JWT Authentication Flow

1. User POSTs credentials to `/api/login`
2. Backend verifies password with `password_verify()`
3. Backend generates a JWT (HS256) containing `{ id, email, iat, exp }`
4. Frontend stores token in `localStorage`
5. Every subsequent request includes `Authorization: Bearer <token>`
6. `JWTFilter` middleware decodes and validates the token before the controller runs
7. Decoded payload is attached to `$request->jwtPayload` for use in controllers
8. On logout, token is removed from `localStorage`

## Database Relationship

`auth_user` ←→ `teachers` is a **one-to-one** relationship:
- `teachers.user_id` is a UNIQUE foreign key referencing `auth_user.id`
- Deleting a user cascades to delete their teacher record
- The `POST /api/teachers/create-with-user` endpoint wraps both inserts in a **database transaction** — if either insert fails, both are rolled back
