# 📝 Notes App

A secure multi-user Note Taking Web Application built with **PHP**, **MySQL**, **HTML**, and **Bootstrap 5**. Users can register, log in, create personal notes, edit them, and delete them. Each user can only access their own notes.

---

## 📌 Features

- 👤 User Registration
- 🔐 Secure User Login & Logout
- 📝 Create Notes
- ✏️ Edit Notes
- 🗑️ Delete Notes
- 🔒 Session-based Authentication
- 🔑 Password Hashing
- ✅ Input Validation
- 🛡️ Input Sanitization (XSS Protection)
- 💾 MySQL Database using PDO Prepared Statements
- 📱 Responsive UI with Bootstrap 5

---

## 🛠️ Technologies Used

- PHP
- MySQL
- HTML5
- Bootstrap 5
- PDO (PHP Data Objects)

---

## 📂 Project Structure

```
notes_app/
│
├── includes/
│   ├── db.php
│   ├── auth.php
│   └── functions.php
│
├── register.php
├── login.php
├── dashboard.php
├── create_note.php
├── edit_note.php
├── delete_note.php
├── logout.php
└── index.php
```

---

## 🚀 Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/hamdy62/Note_App.git
```

---

### 2. Move the Project

Copy the project folder into your web server directory.

For XAMPP:

```
xampp/htdocs/
```

Example:

```
xampp/htdocs/notes_app
```

---

### 3. Create the Database

Open **phpMyAdmin** and run:

```sql
CREATE DATABASE NoteApp;

USE NoteApp;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);
```

---

### 4. Configure Database Connection

Open:

```
includes/db.php
```

Edit your database credentials:

```php
$dsn = 'mysql:host=localhost;dbname=NoteApp';
$user = 'root';
$pass = 'yourPassword';
```

---

### 5. Run the Project

Start **Apache** and **MySQL** from XAMPP.

Open your browser:

```
http://localhost/notes_app/
```

---

## 🔒 Security Features

- Passwords are hashed using `password_hash()`.
- Password verification uses `password_verify()`.
- SQL Injection protection with PDO Prepared Statements.
- User input is sanitized using `htmlspecialchars()`.
- Email validation using `filter_var()`.
- Password validation before registration.
- Session authentication to protect private pages.
- Users can only edit or delete their own notes.

---

## 📸 Screenshots

## Login Page

![Login](screenshots/login.png)

## Register Page

![Register](screenshots/register.png)

## Dashboard

![Dashboard](screenshots/dashboard.png)

## Create Note

![Create Note](screenshots/create_note.png)

---

## 👨‍💻 Author

**Hamdy Alaa**

- GitHub: https://github.com/hamdy62

---
