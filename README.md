

# 🐳 How to Run Daily Expense Tracking System using Docker

## 🔧 Prerequisites

* Install **Docker**
* Install **Docker Compose**

---

## 📁 Project Structure

Make sure your project looks like this:

```
project/
│
├── docker-compose.yml
├── dets/                # PHP project files
├── sql_file/
│   └── detsdb.sql       # Database file
└── Dockerfile
```

---

## 🚀 Steps to Run the Project

### 1. Download & Extract

* Download the ZIP file
* Extract it
* Keep the `dets` folder and `sql_file` folder inside your project directory

---

### 2. Update Database Connection

Open your PHP file and ensure:

```php
$con=mysqli_connect("db", "root", "root", "detsdb");
```

✔️ This is required for Docker (not localhost)

---

### 3. Create Dockerfile

```dockerfile
FROM php:8.2-apache

RUN docker-php-ext-install mysqli

COPY ./dets /var/www/html

EXPOSE 80
```

---

### 4. Create docker-compose.yml

```yaml
version: '3.8'

services:
  web:
    build: .
    container_name: php_app
    ports:
      - "8000:80"
    volumes:
      - ./dets:/var/www/html
    depends_on:
      - db

  db:
    image: mysql:5.7
    container_name: mysql_db
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: detsdb
    volumes:
      - ./sql_file/detsdb.sql:/docker-entrypoint-initdb.d/detsdb.sql

  phpmyadmin:
    image: phpmyadmin/phpmyadmin
    container_name: phpmyadmin
    restart: always
    ports:
      - "8080:80"
    environment:
      PMA_HOST: db
      MYSQL_ROOT_PASSWORD: root
    depends_on:
      - db
```

---

### 5. Run the Project

Open terminal in project folder:

```bash
docker-compose up --build
```

---

### 6. Access the Application

* 🌐 Website → [http://localhost:8000](http://localhost:8000)
* 🛠️ phpMyAdmin → [http://localhost:8080](http://localhost:8080)

---

## 🔐 Login Credentials

### 👤 User Panel

* Username: [testuser@gmail.com](mailto:testuser@gmail.com)
* Password: Test@123

---

# ⚠️ Important Notes

* First run may take **10–20 seconds** (MySQL startup time)
* Do NOT use `localhost` in PHP → always use `db`
* If DB not loaded:

  ```bash
  docker-compose down -v
  docker-compose up --build
  ```

---

# 🧠 Simple Understanding

| Container  | Purpose               |
| ---------- | --------------------- |
| web        | Runs PHP website      |
| db         | Runs MySQL database   |
| phpmyadmin | UI to manage database |

---

# ✅ Final Result

✔️ No need for XAMPP/WAMP
✔️ Fully portable project
✔️ Runs anywhere with Docker

