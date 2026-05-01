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