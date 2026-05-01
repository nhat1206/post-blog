# Software Architectural Pattern Documentation

## 📌 Overview
This project follows a **Model–View–Controller (MVC)** architectural pattern adapted for building **RESTful APIs** using Laravel. Instead of traditional views (Blade templates), the application returns **JSON responses**, making it an **API-based MVC architecture**.

---

## 🧠 Architectural Pattern

### ✅ Primary Pattern: MVC (Model–View–Controller)

| Component | Responsibility | Implementation |
| :--- | :--- | :--- |
| **Model** | Data structures and database interaction | `User`, `Post` |
| **Controller** | Handling HTTP requests and orchestration | `UserController`, `PostController` |
| **View** | Presentation layer | ❌ Not used (JSON response) |

---

## 🔄 Request Flow
```text
Client  ──►  Controller  ──►  Model  ──►  Database
                │
                └──►  JSON Response
```
---

## 🛠️ Installation & Setup
1. Clone the Repository
```text
git clone https://github.com/nhat1206/post-blog.git
cd post-blog
```
2. Install Dependencies
Install the PHP packages via Composer and frontend/tooling dependencies via NPM.

````bash
composer install
npm install
````

3. Environment Configuration
Open the .env file and update the DB_DATABASE, DB_USERNAME, and DB_PASSWORD fields to match

````text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=post-blog
DB_USERNAME=root
DB_PASSWORD=

````

4. Generate Application Key

````text
php artisan key:generate
````

5. Database Migrations

````text
php artisan migrate
````

6. Start the Application
````bash
php artisan serve
````


🧪 Running Tests
````bash
php artisan test
````