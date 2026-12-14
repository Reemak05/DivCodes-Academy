*# DivCodes Academy
### Academy Management & Student Learning Platform

A web-based academy platform designed to bring course management and student learning experiences together. DivCodes Academy combines an administrative dashboard with a student-facing website, supported by PHP and MySQL database integration.

<p align="center">
  <strong>Manage Courses. Connect Students. Support Learning.</strong>
</p>

---

## Overview

DivCodes Academy is a web development project focused on building an organized platform for managing an educational academy.

The application is structured around two main environments:

- **Admin Dashboard:** Provides administrative tools for managing academy data, including courses and categories, with dashboard statistics and registration information.
- **Student Website:** Allows visitors to explore courses, view detailed course information, and access student registration and learning pages.

The project combines responsive frontend development with PHP backend functionality and database connectivity.

## Core Modules

### 1. Admin Dashboard

An administrative interface for managing academy information.

**Dashboard**
- Overview of academy statistics.
- Total courses and students.
- Registration statistics.
- Active course overview.
- Recent registration information.

**Course Management**
- Add new courses.
- Edit existing course information.
- Delete courses.
- Manage course descriptions and pricing.
- Set course levels, duration, and status.
- Upload and manage course images.
- Add learning outcomes and requirements.

**Category Management**
- Add categories.
- Edit category information.
- Delete categories.
- Manage category status.
- Search and filter categories.

**Additional Admin Interfaces**
- Student management interface.
- Registration management interface.

### 2. Student Website

A responsive website for discovering academy courses and accessing student services.

**Homepage**
- Academy introduction.
- Featured courses.
- Responsive navigation.
- Information about the academy.

**Course Catalog**
- Dynamic course listing.
- Course search.
- Category filtering.
- Difficulty-level filtering.
- Price filtering.
- Duration filtering.
- Course result counter.
- Reset filters functionality.

**Course Details**
- Individual course information.
- Course category and description.
- Course image.
- Duration and difficulty level.
- About the course.
- Learning outcomes.
- Course requirements.
- Enrollment call-to-action.

**Student Pages**
- Student registration interface.
- My Courses / learning dashboard interface.
- Contact page.

### 3. Authentication

The project includes PHP-based authentication components:

- Student account registration.
- Login using username or email.
- Password hashing and verification.
- Session-based authentication.
- Role-based access checks for admin pages.
- Logout functionality.

### 4. Database Integration

The application uses MySQL with PHP Data Objects (PDO).

Database functionality includes:
- Retrieving courses and categories.
- Managing course records.
- Managing category records.
- Creating student accounts.
- Storing student information.
- Retrieving dashboard statistics and registration information.

## Technology Stack

| Technology | Application |
|---|---|
| HTML5 | Page structure |
| CSS3 | Custom styling and responsive layouts |
| Bootstrap 5 | UI components and responsive design |
| JavaScript | Interactive functionality |
| PHP | Backend development |
| MySQL | Relational database |
| PDO | Database connectivity |
| XAMPP | Local development environment |
| Git & GitHub | Version control |

## Project Architecture

```text
DivCodes/
│
├── admin/                  # Admin dashboard
│   ├── index.php           # Dashboard overview
│   ├── courses.php         # Course management
│   ├── categories.php      # Category management
│   ├── students.php       # Student management interface
│   ├── registrations.php  # Registration interface
│   ├── css/
│   └── js/
│
├── student/                # Student-facing website
│   ├── index.php           # Homepage
│   ├── courses.php         # Course catalog
│   ├── course-details.php  # Individual course details
│   ├── register.php        # Student registration interface
│   ├── my-courses.php      # Student learning interface
│   ├── contact.php         # Contact page
│   ├── css/
│   └── js/
│
├── config/
│   └── database.php        # PDO database connection
│
├── includes/
│   └── auth.php            # Authentication helpers
│
├── img/                    # Application images
│
├── login.php               # Login
├── signup.php              # Account creation
├── logout.php              # Logout
└── README.md
```

## Database & Backend

The application connects to a MySQL database through a centralized PDO configuration file:

`config/database.php`

Authentication and session-related helper functions are maintained in:

`includes/auth.php`

Prepared statements are used for database operations, and password hashing is used when creating student accounts.

The database supports course and category information, student accounts, and registration records.

## Installation & Setup

### Requirements

- PHP
- MySQL
- XAMPP
- Web browser
- Git (optional)

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 2. Move the Project

Place the project inside the XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\DivCodes
```

### 3. Start XAMPP

Start Apache and MySQL from the XAMPP Control Panel.

### 4. Configure the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create the database:

```text
divcodes-db
```

Import or create the required database tables using your project database schema.

**Note:** A database export is not currently included in this repository. The database schema must be supplied separately for a complete fresh installation.

### 5. Configure Database Connection

Open:

```text
config/database.php
```

Update the host, database name, username, and password according to your local environment.

### 6. Run the Application

Student Website:

```text
http://localhost/DivCodes/student/
```

Admin Dashboard:

```text
http://localhost/DivCodes/admin/
```

Login:

```text
http://localhost/DivCodes/login.php
```

## Development Notes

The project currently contains both database-driven PHP functionality and frontend interfaces that use browser-side JavaScript and Local Storage.

Some administrative and student-facing pages are still being integrated with the backend. Features should be considered complete only when their corresponding database operations and workflows are implemented and tested.

## Project Goals

- Develop a full-stack academy management platform.
- Practice PHP and MySQL integration.
- Implement structured database operations.
- Build responsive administrative and student interfaces.
- Develop authentication and session management.
- Create a maintainable and organized project structure.

## Author

**Reem Abou Khalil**

Computer Science Graduate

GitHub: [@Reemak05](https://github.com/Reemak05)

---

<p align="center">
  <strong>DivCodes Academy</strong>
  <br/>
  <em>Connecting Education, Technology, and Opportunity.</em>
</p>**
