# HR Management System

A web-based **Human Resources Management System** built with **PHP 8** and **CodeIgniter 4** on a **MySQL** database.

HR managers can manage employees, departments, attendance and salaries from one dashboard. Employees sign in to see their own profile, mark their daily attendance and view their salary.

---

## Features

### HR Manager
- **Dashboard** with totals for employees, departments, attendance records and salaries
- **Employees**: add, edit and delete employees, with role, position, department and profile photo
- **Departments**: create and delete departments (a department that still has employees can't be deleted)
- **Attendance**: see who is present today
- **Salaries**: assign and update employee salaries

### Employee
- Personal dashboard and profile page
- **Mark present** once per day and view their own attendance history
- View their own salary

### Security
- Passwords are hashed with PHP's `password_hash()` / `password_verify()`
- Role-based access with CodeIgniter **filters**:
  - `auth` allows any signed-in user
  - `hr` allows only the **HR Manager** role
- Server-side form validation (required fields, valid and unique email and username, minimum lengths, allowed roles)

---

## Tech stack

| Area | Technology |
|---|---|
| Language | PHP 8.2+ |
| Framework | CodeIgniter 4 (MVC) |
| Database | MySQL / MariaDB |
| Front end | HTML, CSS, JavaScript |
| Local server | XAMPP (Apache + MySQL) |

---

## Getting started

### Requirements
- [XAMPP](https://www.apachefriends.org/) (or any Apache/PHP 8.2+/MySQL setup)
- PHP extensions `intl` and `mbstring` (in XAMPP, enable `extension=intl` in `php.ini`)

### 1. Get the code
Clone the project into XAMPP's `htdocs` folder as `ci`:

```bash
cd C:\xampp\htdocs
git clone https://github.com/NaderManna/HR-Management-System.git ci
```

### 2. Create the database
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open **phpMyAdmin** at http://localhost/phpmyadmin.
3. Go to the **Import** tab and import [`database/hr_system.sql`](database/hr_system.sql).

This creates the `hr_system` database with its tables, three sample departments and a demo HR manager account.

### 3. Configure (optional)
The default settings work with XAMPP out of the box: MySQL user `root`, no password, database `hr_system`.
To change them, copy `env` to `.env` and edit the `database.default.*` and `app.baseURL` values.

### 4. Open the app
Go to **http://localhost/ci/public/** and sign in with the demo account:

| Role | Username | Password |
|---|---|---|
| HR Manager | `admin` | `password123` |

Change this password after you sign in for the first time.

---

## Project structure

```
ci/
├── app/
│   ├── Config/         Routes, database and app settings
│   ├── Controllers/    Auth, Dashboard, Users, Departments, Attendance, Salaries
│   ├── Filters/        AuthFilter (signed in) and HRFilter (HR Manager only)
│   ├── Models/         UserModel, DepartmentModel, AttendanceModel, SalaryModel
│   └── Views/          Layout, dashboard, users, departments, attendance and salary pages
├── database/
│   └── hr_system.sql   Database structure and sample data
├── public/             Web root: index.php, CSS, JS and images
├── system/             CodeIgniter 4 framework
└── writable/           Cache, logs and sessions (not uploaded to GitHub)
```

---

## Database

| Table | Purpose |
|---|---|
| `departments` | Company departments |
| `users` | Employees and HR managers (role: `employee` or `hr_manager`) |
| `attendance` | One record per employee per day |
| `salaries` | Salary assigned to each employee |

---

## License

The CodeIgniter 4 framework included in `system/` is released under the MIT License. See [LICENSE](LICENSE).
