# Eduix

Eduix is a PHP + MySQL based e-learning web app with:
- Landing page
- User signup and login
- Dashboard UI with profile, course, certificate, feedback, and contact sections
- Video redirection endpoint
- Profile update endpoint

## Tech Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local server: Apache (XAMPP, MAMP, or similar)

## Project Structure

- `index.html`: Public landing page
- `login.HTML`: Combined sign-up/sign-in page
- `signup.php`: Creates new user records
- `login.php`: Authenticates users and starts session
- `dashbord.php`: Main authenticated dashboard page
- `dashbord.css`, `dashbord.js`: Dashboard styles and interactions
- `update_profile.php`: Saves profile sections (about, skills, education)
- `submit_feedback.php`: Stores feedback form submissions
- `watch_video.php`: Finds a video path from DB and redirects
- `latest_user.php`: Returns latest username (used by dashboard JS)
- `contact.php`: Sends contact form email via PHP `mail()`
- `videos/`: Video course pages
- `certificates/`: Certificate pages

## Prerequisites

- PHP 8.0+
- MySQL 5.7+ (or MariaDB equivalent)
- Apache/Nginx
- Browser

## Local Setup

1. Place this project in your web root, for example:
   - XAMPP macOS: `/Applications/XAMPP/xamppfiles/htdocs/eduix`
2. Start Apache and MySQL.
3. Create the database and tables (SQL below).
4. Open in browser:
   - Landing: `http://localhost/eduix/index.html`
   - Login/Signup: `http://localhost/eduix/login.HTML`

## Database Setup

Run this SQL in phpMyAdmin or MySQL CLI:

```sql
CREATE DATABASE IF NOT EXISTS user_auth;
USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    about_me TEXT NULL,
    skills TEXT NULL,
    education TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    feedback_type VARCHAR(50) NOT NULL,
    course_name VARCHAR(255) NULL,
    rating INT NULL,
    feedback_title VARCHAR(255) NOT NULL,
    feedback_message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    video_name VARCHAR(255) NOT NULL UNIQUE,
    video_path VARCHAR(500) NOT NULL
);
```

Optional seed data for `videos` table:

```sql
INSERT INTO videos (video_name, video_path) VALUES
('Advanced Web Development', 'videos/adv dw.html'),
('Introduction to Data Science', 'videos/ds.html'),
('UX Design Fundamentals', 'videos/uxv.html'),
('Machine Learning Fundamentals', 'videos/mlv.html'),
('Advanced JavaScript Concepts', 'videos/jsv.html'),
('Python for Data Analysis', 'videos/pythonv.html');
```

## Notes About Current Codebase

- File names are case-sensitive on many servers. Keep these exact names:
  - `login.HTML`, `login.CSS`, `final login.JS`
- Some files and links use inconsistent naming (`dashbord` spelling, mixed case extensions).
- `contact.php` uses PHP `mail()` and needs a mail-capable local/server config.

## Basic User Flow

1. Open `index.html` and click login.
2. Create account from sign-up tab.
3. Login with created credentials.
4. You are redirected to `dashbord.php`.
5. Use dashboard sections for courses, profile, feedback, and contact.

## Troubleshooting

- "Connection failed" errors:
  - Verify MySQL is running and DB credentials in PHP files are correct.
- Redirect/login issues:
  - Ensure `users` table exists and password is hashed by `signup.php`.
- 404 for assets/pages:
  - Check exact file names and case.

## Future Improvements

- Add CSRF protection and stronger server-side validation.
- Refactor repeated DB connection code into shared config.
- Add logout endpoint that destroys session.
- Add password reset flow.
- Normalize file naming (lowercase, no spaces) for portability.
