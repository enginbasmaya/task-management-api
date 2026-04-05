# Task Management API

A robust and high-performance RESTful API built with **Laravel 11**, designed for efficient task management with built-in caching and security.

## 🚀 Key Features

- **Authentication**: Secure token-based authentication using **Laravel Sanctum**.
- **Task Management**: Full CRUD capabilities for task resources.
- **Advanced Filtering**: Filter tasks by `status` and `priority`.
- **Caching**: High-performance listing with **Redis** (10-minute TTL with auto-invalidation).
- **Security**: Granular access control using **Laravel Policies** (users can only access their own data).
- **Validation**: Strict data integrity via **Form Requests**.
- **Transformation**: Consistent JSON responses using **API Resources**.

## 🛠 Tech Stack

- **Framework**: Laravel 11 (PHP 8.3+)
- **Database**: SQLite (Zero configuration required)
- **Cache**: Redis (via Docker)
- **Server**: Laravel Herd (Recommended for Windows/Mac)

## 📦 Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone https://github.com/enginbasmaya/task-management-api
   cd task-management-api
   ```

2. **Install dependencies**:
   ```bash
   composer install
   ```

3. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database & Seeding**:
   ```bash
   # Creates the SQLite file and populates it with sample data
   php artisan migrate:fresh --seed
   ```

5. **Start Redis (Docker)**:
   ```bash
   docker-compose up -d
   ```

6. **Serve the Application**:
   - **Using Herd (Recommended)**: The project will be accessible at `http://task-management-api.test`.
   - **Using Artisan**: `php artisan serve`

## <a id="api-endpoints">🚦 API Endpoints</a>

### Authentication
| Method | Endpoint             | Description          | Auth |
| ------ | -------------------- | -------------------- | ---- |
| POST   | `/api/auth/register` | Register a new user  | No   |
| POST   | `/api/auth/login`    | Login & Get Token    | No   |
| POST   | `/api/auth/logout`   | Invalidate Token     | Yes  |

### Tasks
| Method | Endpoint               | Description              | Auth |
| ------ | ---------------------- | ------------------------ | ---- |
| GET    | `/api/tasks`           | List tasks (Filtered)    | Yes  |
| POST   | `/api/tasks`           | Create a new task        | Yes  |
| GET    | `/api/tasks/{id}`      | View specific task       | Yes  |
| PUT    | `/api/tasks/{id}`      | Update specific task     | Yes  |
| DELETE | `/api/tasks/{id}`      | Delete specific task     | Yes  |
| PATCH  | `/api/tasks/{id}/status`| Quick status update      | Yes  |

## 🧪 Testing Credentials

You can use the following seeded user for quick testing:
- **Email**: `test@example.com`
- **Password**: `password`

## 📊 Filtering Examples

Retrieve pending tasks with high priority:
`GET /api/tasks?status=pending&priority=high`

---
**Developer**: Engin BAŞMAYA — [GitHub](https://github.com/enginbasmaya)
