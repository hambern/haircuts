# FlightPHP / Webbserverprogrammering 1 — AGENTS.md

This file provides architectural rules, coding standards, and operational guidelines for AI coding agents working within this repository.

---

## 🎯 Repository Overview & Purpose

This repository is an educational starter template for the Swedish upper secondary school course **Webbserverprogrammering 1 (WESWEB01, 100p)**. It uses the lightweight **FlightPHP microframework (v3)** configured in a clean **MVC (Model - View - Controller)** architecture.

### Primary Goals:
- **Pedagogical Clarity:** Teach fundamental web server concepts, the HTTP request-response lifecycle, routing, relational database persistence (MySQL/PDO), and web security without hiding mechanisms behind heavy framework magic.
- **Simplicity & Speed:** Follow FlightPHP's core philosophy — fast, simple, extensible, and free from unnecessary enterprise overhead.
- **Grading Alignment:** Enable students to build projects demonstrating competencies across Skolverket's grading criteria (Betyg E, C, and A).

---

## 🦅 FlightPHP Philosophy & Core Guidelines

- **Simplicity & Performance:** All Flight projects are meant to be kept simple and fast. Performance and transparency are top priorities.
- **Not a Bloated Framework:** This is not a Laravel, Symfony, or Yii clone. Avoid introducing complex service containers, heavy ORM layers, or excessive abstraction layers unless explicitly requested.
- **Extensible & Modular:** Features should be built as clean, focused classes (Controllers, Models) rather than bloating the bootstrap file.
- **Explicit over Magic:** Prefer explicit database queries and clear controller actions over implicit framework magic.

---

## 🏗️ Architecture & Directory Structure

```text
flight/
├── config.sample.php       # Safe configuration template (committed to Git)
├── config.php              # Local environment & DB credentials (ignored in Git)
├── controllers/            # Controller classes (namespace: App\Controllers)
│   └── HomeController.php  # Handles entry routes and view rendering
├── models/                 # Data models & SQL queries (namespace: App\Models)
│   └── .gitkeep            # Student-created models live here
├── views/                  # HTML templates and UI presentation
│   ├── layout.php          # Main HTML shell ($content injection)
│   └── home.php            # View content template
├── .htaccess               # Apache routing & security rules (no public/ folder)
├── .gitignore              # Ignores vendor/ and config.php
├── composer.json           # PSR-4 autoloading for App\Controllers and App\Models
├── index.php               # Front Controller, bootstrap, and route definitions
├── README.md               # Student curriculum guide & grading criteria
└── AGENTS.md               # Agent instructions and repository map
```

---

## 📐 Core Engineering Principles for Agents

### 1. Web Root & Front Controller
- The project runs directly in the root folder (`/flight/`), **without a separate `public/` folder**.
- All incoming web traffic is rewritten by `.htaccess` to `index.php`.
- **Security Rule:** `.htaccess` MUST block direct HTTP access to sensitive files and directories (`vendor/`, `controllers/`, `models/`, `views/`, `config.php`, `.git`, `composer.*`).

### 2. Strict MVC Separation
- **Models (`models/`):** Handle database operations, SQL queries, calculations, and data persistence. Models NEVER render HTML or access `$_GET`/`$_POST` directly.
- **Views (`views/`):** Pure HTML templates. Views NEVER execute SQL queries or connect to the database. All dynamic variables MUST be escaped using `htmlspecialchars()`.
- **Controllers (`controllers/`):** Request coordinators. Controllers receive requests from routes, call Models for data, and pass data arrays to `Flight::render()`.
- **Router (`index.php`):** Maps HTTP methods and URL paths to Controller methods.

### 3. Autoloading & Namespaces (PSR-4)
- All controllers use namespace `App\Controllers;` and map to `controllers/`.
- All models use namespace `App\Models;` and map to `models/`.
- Never use manual `require` or `include` for classes. Run `composer dump-autoload` if new namespaces are registered.

### 4. Database Access (`Flight::db()`)
- Database access uses Flight's built-in `flight\database\PdoWrapper`.
- Registered once in `index.php` as `Flight::register('db', PdoWrapper::class, ...)`.
- Credentials must always be read from `config.php`, never hardcoded.
- **Security Rule (SQL Injection):** All queries with dynamic input MUST use parameterized queries / prepared statements (e.g. `Flight::db()->fetchRow("SELECT * FROM users WHERE id = ?", [$id])`). Never concatenate raw strings into SQL.

### 5. Templating Convention
- Layout rendering uses two-step rendering:
  ```php
  Flight::render('subview_name', $dataArray, 'content');
  Flight::render('layout', ['title' => 'Page Title']);
  ```
- In `views/layout.php`, the subview HTML is rendered via `<?= $content ?>`.

---

## 💻 Coding Standards

- **PHP Version:** PHP 7.4+ and PHP 8.x compatible.
- **Code Style:** Follow **PSR-12** coding standards (consistent indentation, brackets, visibility keywords).
- **Strict Comparisons:** Use strict comparisons (`===`, `!==`) instead of loose comparisons (`==`, `!=`).
- **Class Methods:** Controller and Model methods are typically `public static function methodName(...)` for clean routing syntax:
  ```php
  Flight::route('GET /path', [ExampleController::class, 'index']);
  Flight::route('POST /path', [ExampleController::class, 'handlePost']);
  ```
- **Form Handling:** POST data is read via `Flight::request()->data->fieldName`.
- **URL Parameters:** Dynamic route parameters are captured using `@param` syntax:
  ```php
  Flight::route('GET /products/@id:[0-9]+', [ProductController::class, 'show']);
  ```
- **Error Handling & Debugging:** Keep error reporting simple. Use `ini_set('display_errors', 1);` during development, but never leak sensitive credentials in production.

---

## 🎓 Course Learning Objectives (WESWEB01 Alignment)

When assisting students, agents should guide work toward meeting course criteria:

- **🟢 Level E (Pass):**
  - Basic separation of HTML presentation from server logic using views and controllers.
  - Simple data persistence between page visits (reading/writing to MySQL or session).
  - Basic security awareness (using `htmlspecialchars()` and keeping passwords out of Git).
  - Readable, understandably commented code.

- **🟡 Level C (Good):**
  - Consistent and complete MVC separation (views contain zero SQL, models contain zero HTML).
  - Permanent relational database storage with structured queries (CRUD).
  - Adherence to PSR standards with clean naming conventions.
  - Quality assurance via structured manual test plans.
  - Server-side input validation and prepared statements against SQL injection.

- **🔴 Level A (Excellent):**
  - Full database-driven product with multiple related tables (Foreign Keys, `JOIN` queries).
  - Robust authentication and session handling using secure hashing (`password_hash()`, `password_verify()`).
  - Protection against advanced vulnerabilities (CSRF, unauthorized route access, session hijacking).
  - Comprehensive documentation of software architecture, APIs, and test protocols.

---

## 🚫 Anti-Goals & What NOT to Do

- **DO NOT** introduce heavy ORM layers (like Doctrine or complex Active Record) unless explicitly requested. Plain SQL via `Flight::db()` is a key learning objective for students.
- **DO NOT** re-create a `public/` folder or change routing away from `.htaccess` in the root unless instructed.
- **DO NOT** hardcode database passwords or commit `config.php` to Git.
- **DO NOT** write mixed PHP/HTML spaghetti in `index.php` — maintain clean MVC boundaries.
- **DO NOT** overcomplicate the codebase with enterprise abstractions (factories, dependency injection containers, service providers). Keep it readable and intuitive for high school students.
