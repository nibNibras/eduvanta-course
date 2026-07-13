# 📚 Eduvanta Course

**Eduvanta** is a web-based Learning Management System (LMS) designed to provide an engaging online learning experience for students while enabling administrators to efficiently manage courses, lessons, and student enrollments through a centralized platform.

<img width="1366" height="600" alt="Landing Page 1" src="https://github.com/user-attachments/assets/0d965c0c-195b-432e-9ec5-4ecf012474b2" />

## 🚀 Key Features

### 👨‍💼 Admin
* **Dashboard Analytics:** Monitor total users, courses, and lessons from a centralized dashboard.
* **Course Management:** Create, edit, delete, and organize courses with thumbnails, duration, and difficulty levels.
* **Lesson Management:** Add, edit, delete, and reorder lessons within each course using a rich text editor.
* **User Management:** View and manage registered users with role-based access control.

### 👨‍🎓 Student
* **Course Enrollment:** Browse available courses and enroll with a single click.
* **Learning Dashboard:** Continue enrolled courses and monitor learning progress.
* **Course Detail:** View course information, lesson lists, duration, and difficulty level.
* **Progress Tracking:** Automatically records completed lessons and displays course progress.

### 🔒 Security
* **Authentication & Authorization:** Secure login system with role-based access for Admin and Student.
* **Protected Routes:** Middleware prevents unauthorized access to restricted pages.

---

## 🛠️ Tech Stack

* **Framework:** Laravel 12 (PHP)
* **Frontend:** Blade, Bootstrap 5, Bootstrap Icons
* **Database:** MySQL
* **Rich Text Editor:** CKEditor
* **Storage:** Laravel File Storage
* **Architecture:** MVC (Model-View-Controller)

---

## 💻 Installation Guide

1. **Clone the Repository**
```bash
git clone https://github.com/nibNibras/eduvanta-course.git
cd eduvanta
```

2. **Install Dependencies**
```bash
composer install
```

3. **Configure Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure Database**

Update your `.env` file:

```env
DB_DATABASE=eduvanta
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run Migrations**
```bash
php artisan migrate
```

6. **Create Storage Link**
```bash
php artisan storage:link
```

7. **Start the Development Server**
```bash
php artisan serve
```
