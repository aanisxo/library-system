# 📚 Library Management System

A web-based Library Management System for recording **books**, **members** and **borrowing transactions**. Built as a group project for **BICS 2306 Software Engineering (Assignment 2)** at the Kulliyyah of Information & Communication Technology (KICT), International Islamic University Malaysia (IIUM).

**Group:** eDevz · **Section:** 5 · **Semester:** 1, 2026/2027 · **Lecturer:** Dr. Siti Asma Mohammed

---

## ✨ Features

- 🔐 **Librarian login:** access to all pages is protected by an email and password.
- 📖 **Books module:** add, view, edit and delete books (title, author, ISBN, category, copies available).
- 👤 **Members module:** add, view, edit and delete members (name, member number, email, phone).
- 🔁 **Borrowings module (main feature: Borrow a Book):**
  - Record a loan for a registered member with a borrow date and due date (default loan period: **30 days**).
  - Available copies decrease automatically when a book is borrowed.
  - Mark a loan as **returned**, which restores one copy.
  - Edit or delete a loan record (deleting a loan that is still borrowed also restores the copy).
- ✅ **Validation:** required fields, valid book and member, and due date not earlier than the borrow date.
- 🚫 A book **cannot be borrowed when no copies are available**.

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 (PHP 8.3) |
| Database | MySQL |
| Front end | Blade templates, HTML, CSS, Bootstrap 5.3 (via CDN) |
| Local server | Laragon (XAMPP also works) |
| Browser | Google Chrome |

## 📸 Screenshots

| Login | Books |
|---|---|
| ![Login](docs/screenshots/login.png) | ![Books](docs/screenshots/books.png) |

| Members | Borrowings |
|---|---|
| ![Members](docs/screenshots/members.png) | ![Borrowings](docs/screenshots/borrowings.png) |

## 🚀 Getting Started

### Prerequisites

- [Laragon (Full)](https://laragon.org) or XAMPP, with **PHP 8.3** and **MySQL**
- [Composer](https://getcomposer.org) (included in Laragon Full)
- [Git](https://git-scm.com)

Node.js is **not** needed.

### Installation

Open the Laragon terminal (click **Start All** first so MySQL is running).

```bash
cd C:\laragon\www
git clone https://github.com/aanisxo/library-system.git
cd library-system
composer install
copy .env.example .env
php artisan key:generate
```

### Database setup

1. Create an empty MySQL database called `library_db` (Laragon → Database → HeidiSQL).
2. Open `.env` and set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=
```

3. Create the tables and load the data:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed --class=LibrarianSeeder
php artisan db:seed --class=DemoDataSeeder
```

### Run the app

```bash
php artisan serve
```

Open **http://127.0.0.1:8000** in Google Chrome.

### 🔑 Demo login

| Email | Password |
|---|---|
| `librarian@library.test` | `password123` |

> These are demo credentials for the academic prototype only.

### Sample data

`DemoDataSeeder` loads 12 books, 8 members and 8 loans (borrowed, returned and overdue). **It deletes all existing books, members and borrowings first**, so it also works as a reset before testing.

## 🧭 How to use

**Borrow a Book**

1. Log in, then open **Borrowings**.
2. Click **Borrow a Book**.
3. Choose a book and a member, and confirm the borrow date and due date.
4. Click **Save**. The loan appears with the status **Borrowed** and the book's copies drop by one.

**Return a book:** click **Return** on a loan (or edit it and enter a return date). The status changes to **Returned** and the copy is added back.

## 📏 Business rules

1. A book can be borrowed only if at least one copy is available.
2. The due date must be on or after the borrow date.
3. The default borrow date is today, and the default due date is 30 days later.
4. Borrowing, returning and deleting a loan update the book's available copies in the same database transaction.

## 🗄️ Database

```mermaid
erDiagram
    BOOKS ||--o{ BORROWINGS : "is borrowed in"
    MEMBERS ||--o{ BORROWINGS : borrows

    BOOKS {
        bigint id PK
        string title
        string author
        string isbn UK
        string category
        int copies_available
    }
    MEMBERS {
        bigint id PK
        string name
        string member_no UK
        string email
        string phone
    }
    BORROWINGS {
        bigint id PK
        bigint book_id FK
        bigint member_id FK
        date borrow_date
        date due_date
        date return_date
        string status
    }
```

The login uses Laravel's built-in `users` table.

## 🔗 Routes

| Method | URL | Purpose |
|---|---|---|
| GET / POST | `/login` | Login page and sign in |
| POST | `/logout` | Sign out |
| Resource | `/books` | Books CRUD |
| Resource | `/members` | Members CRUD |
| Resource | `/borrowings` | Borrowings CRUD |
| PATCH | `/borrowings/{id}/return` | Mark a loan as returned |

All routes except `/login` require the librarian to be logged in.

## 📁 Project structure (main files)

```
app/
├── Http/Controllers/
│   ├── AuthController.php
│   ├── BookController.php
│   ├── MemberController.php
│   └── BorrowingController.php
└── Models/ (Book, Member, Borrowing, User)
database/
├── migrations/ (books, members, borrowings)
└── seeders/ (LibrarianSeeder, DemoDataSeeder)
resources/views/
├── layouts/app.blade.php
├── auth/login.blade.php
├── books/ · members/ · borrowings/
routes/web.php
```

## 🧪 Testing

The prototype was tested manually using test cases derived from the **Borrow a Book** use case (see the project report, Section 7.4):

| Test case | Scenario |
|---|---|
| TC_BOR_01 | Borrow a book with valid data |
| TC_BOR_02 | Borrow a book with no copies available |
| TC_BOR_03 | Submit the form with required fields empty |
| TC_BOR_04 | Due date earlier than the borrow date |

Run `php artisan db:seed --class=DemoDataSeeder` before each test run to reset the data.

## 👥 Team (eDevz)

| Name | Matric No. | Main responsibility |
|---|---|---|
| Dayang Anis Humaira' binti Abang Eddy Allyanni | 2517066 | Project setup, database, login, Borrowings module |
| Alya Khadeeja binti Mohamad Fadli | 2515476 | Books module, interviews |
| Wan Nabihah binti Abdul Majid | 2510050 | Members module, survey, use case specification |
| Wan Nurqaisara Damia binti Wan Mohd Adnan | 2517834 | Layout and navigation, diagrams |
| Nur Ain Asyiqin binti Mohamad Husain | 2519030 | UI polish, screenshots, documentation |

## 🌿 Git workflow

```bash
git checkout main
git pull
git checkout -b your-branch-name
# ...work...
git add .
git commit -m "describe your change"
git push -u origin your-branch-name
```

Then open a pull request on GitHub. Do not push directly to `main`.

## 🩺 Troubleshooting

| Problem | Fix |
|---|---|
| `could not find driver` or connection refused | MySQL isn't running. Click **Start All** in Laragon. |
| `Nothing to migrate` but `library_db` is empty | `.env` points to a different database. Fix `DB_DATABASE`, then `php artisan config:clear`. |
| `View [layouts.app] not found` | The file must be at `resources/views/layouts/app.blade.php`. |
| Cannot log in | Run `php artisan db:seed --class=LibrarianSeeder` on your own machine. |
| Old page or odd behaviour | `php artisan view:clear` and `php artisan route:clear` |
| Warning about the `xsl` extension | Harmless. Untick `xsl` in Laragon → PHP → Extensions. |

## 🔭 Future enhancements

Suggested by interviewees but outside this assignment's scope: due-date reminders, online reservation, search filters and book recommendations.

## 📄 Notice

Developed for academic purposes only (BICS 2306, IIUM). Not intended for production use.