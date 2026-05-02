# Week 5–6 Laboratory 3
## CodeIgniter 4 – Student Management System (CRUD + Bootstrap 5)

---

## 📁 File Structure

```
app/
├── Config/
│   └── Routes.php              ← Add routes here
├── Controllers/
│   └── Students.php            ← Full CRUD controller
├── Models/
│   └── StudentModel.php        ← CI4 Model with validation
└── Views/
    ├── layout.php              ← Main Bootstrap layout
    └── students/
        ├── index.php           ← READ (list all students)
        ├── create.php          ← CREATE form
        └── edit.php            ← UPDATE form (pre-filled)

database.sql                    ← Run this first in MySQL
.env                            ← Database config
```

---

## 🚀 Setup Instructions

### Step 1: Install CodeIgniter 4

```bash
composer create-project codeigniter4/appstarter student-management
cd student-management
```

### Step 2: Create Database (MySQL)

Open phpMyAdmin or MySQL CLI and run:

```sql
-- See database.sql file
CREATE DATABASE ci4_lab_db;
USE ci4_lab_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    course VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Step 3: Configure Database (.env)

Copy `.env` to your CI4 project root and update if needed:

```
database.default.hostname = localhost
database.default.database = ci4_lab_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

> ⚠️ Make sure the `.env` file exists at the project root (not inside `app/`).

### Step 4: Copy Project Files

Copy all files from this lab into your CI4 project:

| Source                              | Destination                          |
|-------------------------------------|--------------------------------------|
| `app/Controllers/Students.php`      | `app/Controllers/Students.php`       |
| `app/Models/StudentModel.php`       | `app/Models/StudentModel.php`        |
| `app/Views/layout.php`              | `app/Views/layout.php`               |
| `app/Views/students/index.php`      | `app/Views/students/index.php`       |
| `app/Views/students/create.php`     | `app/Views/students/create.php`      |
| `app/Views/students/edit.php`       | `app/Views/students/edit.php`        |

### Step 5: Add Routes

Open `app/Config/Routes.php` in your CI4 project and add:

```php
$routes->get('/students', 'Students::index');
$routes->get('/students/create', 'Students::create');
$routes->post('/students/store', 'Students::store');
$routes->get('/students/edit/(:num)', 'Students::edit/$1');
$routes->post('/students/update/(:num)', 'Students::update/$1');
$routes->get('/students/delete/(:num)', 'Students::delete/$1');
$routes->get('/', function() { return redirect()->to('/students'); });
```

### Step 6: Enable Sessions (for Flash Messages)

In `app/Config/Filters.php`, make sure `session` is enabled (it is by default in CI4).

### Step 7: Run the App

```bash
php spark serve
```

Then open: **http://localhost:8080/students**

---

## ✅ Features Implemented

| Feature                  | Status |
|--------------------------|--------|
| Bootstrap 5 (CDN)        | ✔      |
| Main Layout File         | ✔      |
| READ – Student List      | ✔      |
| CREATE – Add Student     | ✔      |
| UPDATE – Edit Student    | ✔      |
| DELETE – Remove Student  | ✔      |
| Bootstrap Validation     | ✔      |
| Flash Success Messages   | ✔      |
| Responsive Navbar        | ✔      |
| MVC Architecture         | ✔      |
| CSRF Security            | ✔      |
| esc() Output Escaping    | ✔      |
| allowedFields (Model)    | ✔      |

---

## 🔒 Security Features

- **CSRF Token**: `<?= csrf_field() ?>` added to all forms
- **Output Escaping**: All output uses `esc()` to prevent XSS
- **allowedFields**: Model restricts which fields can be mass-assigned
- **Input Validation**: Server-side validation in controller

---

## 🎨 Bootstrap 5 Components Used

- **Navbar** – `navbar-dark bg-dark`
- **Cards** – form containers with `card shadow-sm`
- **Tables** – `table table-bordered table-striped table-hover`
- **Buttons** – `btn-primary`, `btn-warning`, `btn-danger`, `btn-success`
- **Alerts** – `alert-success`, `alert-danger` for flash/validation messages
- **Badges** – student number displayed as `badge bg-secondary`
- **Bootstrap Icons** – via CDN

---

## 📋 Grading Checklist

- [ ] Database and table created with proper structure
- [ ] .env configured and connection works
- [ ] StudentModel with table, primaryKey, allowedFields
- [ ] Clear MVC separation (Model / View / Controller)
- [ ] READ – data displayed with Bootstrap table
- [ ] CREATE – form inserts data correctly
- [ ] UPDATE – edit form pre-fills and updates correctly
- [ ] DELETE – deletes with confirmation dialog
- [ ] Validation – rules applied, errors shown with Bootstrap alerts
- [ ] Security – esc(), allowedFields, CSRF enabled
- [ ] Bootstrap GUI – navbar, responsive table & forms
- [ ] Clean, readable, properly indented code
