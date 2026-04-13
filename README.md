
---

# 🎓 Student Result Management System (PHP + MySQL + Docker)

A simple web-based **Student Result Management System (SRMS)** built with **PHP** and **MySQL**, containerized using **Docker** for easy setup and deployment.

---

## 📦 Project Structure

```
.
├── docker-compose.yml
├── srms/                  # PHP application source code
├── SQL File/
│   └── srms.sql           # Database dump
└── Readme.txt
```

---

## 🚀 Features

* Admin dashboard for managing:

  * Students
  * Classes
  * Subjects
  * Results
  * Notices
* Student result lookup
* Secure admin login
* MySQL database integration
* Dockerized setup (no manual PHP/MySQL install needed)

---

## 🐳 Run with Docker (Recommended)

### 1. Clone the repository

```bash
git clone https://github.com/your-username/srms.git
cd srms
```

---

### 2. Start the application

```bash
docker-compose up --build
```

---

### 3. Access the application

* 🌐 Web App: [http://localhost:8080](http://localhost:8080)
* 🗄️ phpMyAdmin: [http://localhost:8081](http://localhost:8081)

---

## ⚙️ Default Configuration

### Database

* Database Name: `srms`
* Host: `db`
* Username: `root`
* Password: `root`

> The database will be automatically imported from:

```
SQL File/srms.sql
```

---

## 🔐 Admin Login

| Field    | Value    |
| -------- | -------- |
| Username | admin    |
| Password | Test@123 |

---

## 👨‍🎓 Sample Student

* **Name:** Anuj Kumar
* **Roll ID:** 10861
* **Class:** Fourth (C)

---

## 🛠️ Tech Stack

* PHP 7.4 (Apache)
* MySQL 5.7
* phpMyAdmin
* Docker & Docker Compose

---

## 📁 Docker Services

* **web** → PHP Apache server
* **db** → MySQL database
* **phpmyadmin** → Database UI

---

## 🔧 Useful Commands

### Stop containers

```bash
docker-compose down
```

### Rebuild containers

```bash
docker-compose up --build
```

---

## ⚠️ Notes

* Ensure ports **8080**, **8081**, and **3306** are free.
* If database doesn't load, check volume path:

  ```
  ./SQL File/srms.sql
  ```

  (Make sure the path matches your docker-compose file)

---

## 📄 License

This project is for educational purposes.

---

If you want, I can also:

* Add badges (Docker, PHP version, etc.)
* Create a `.gitignore`
* Improve your `docker-compose.yml` (best practices)
* Add screenshots section for GitHub

Just tell me 👍
