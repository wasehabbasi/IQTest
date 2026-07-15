# Task Manager — Full Stack Assessment (IQT-FSD-2026)

A simple full-stack task manager built with **PHP (REST API) + MySQL + vanilla JS front-end**.

## Folder Structure
```
task-app/
├── public/
│   └── index.html        # Front-end (HTML/CSS/JS)
├── api/
│   ├── config.php         # DB connection
│   ├── tasks.php           # REST API — CRUD for tasks
│   └── weather.php        # Step 3: OpenWeather API integration
├── db.sql                  # Database schema
├── 01_video_script.md
├── 03_api_integration.md
└── 04_architecture_answers.md
```

## Setup Instructions

1. **Requirements**: PHP 8+, MySQL/MariaDB, a local server (XAMPP/WAMP/Laragon, or `php -S`).

2. **Create the database**
   ```bash
   mysql -u root -p < db.sql
   ```
   This creates the `task_manager` database with a `tasks` table and sample rows.

3. **Configure DB credentials**
   Edit `api/config.php` and set `$DB_USER` / `$DB_PASS` to match your local MySQL setup.

4. **Add your OpenWeather API key** (optional, for Step 3)
   Get a free key at https://openweathermap.org/api and paste it into `api/weather.php`.

5. **Run the app**
   From the `task-app` folder:
   ```bash
   php -S localhost:8000
   ```
   Then open **http://localhost:8000/public/index.html**

   (If using XAMPP/WAMP, place the `task-app` folder inside `htdocs`/`www` and visit
   `http://localhost/task-app/public/index.html`.)

## API Endpoints

| Method | Endpoint                  | Description        |
|--------|----------------------------|---------------------|
| GET    | `/api/tasks.php`           | List all tasks      |
| GET    | `/api/tasks.php?id=1`      | Get one task        |
| POST   | `/api/tasks.php`           | Create a task        |
| PUT    | `/api/tasks.php?id=1`      | Update a task        |
| DELETE | `/api/tasks.php?id=1`      | Delete a task        |

**Example — create a task**
```bash
curl -X POST http://localhost:8000/api/tasks.php \
  -H "Content-Type: application/json" \
  -d '{"title":"Buy groceries","description":"Milk, eggs, bread"}'
```

## Database Schema

```sql
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    completed TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## GitHub / Live Demo (fill in before submitting)
- **GitHub Repository Link:** _push this folder to a new repo and paste the link here_
- **Live Demo URL:** _optional — deploy to Render/Railway/000webhost/InfinityFree if desired_

### Quick way to push to GitHub
```bash
cd task-app
git init
git add .
git commit -m "Full stack task manager - PHP/MySQL"
git branch -M main
git remote add origin <your-empty-repo-url>
git push -u origin main
```
