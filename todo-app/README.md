# 📝 Laravel To-Do App

A simple To-Do web application built with Laravel. You can add tasks, mark them as completed, and delete them.

---

## Requirements

Before you start, make sure you have these installed on your computer:

- PHP 8.1 or higher → https://www.php.net/downloads
- Composer → https://getcomposer.org/download/
- Git → https://git-scm.com/

---

## How to Run the Project Locally

### Step 1 — Clone or download the project

```bash
git clone https://github.com/your-username/todo-app.git
cd todo-app
```

Or just extract the ZIP file and open the folder in your terminal.

---

### Step 2 — Install dependencies

```bash
composer install
```

This downloads all the Laravel packages listed in `composer.json`.

---

### Step 3 — Create the environment file

```bash
cp .env.example .env
```

Then generate the application key:

```bash
php artisan key:generate
```

---

### Step 4 — Set up the database

This project uses **SQLite** by default — no need to install MySQL.

Create the database file:

```bash
touch database/database.sqlite
```

Then run the migrations to create the `todos` table:

```bash
php artisan migrate
```

---

### Step 5 — Start the development server

```bash
php artisan serve
```

Now open your browser and go to:

```
http://127.0.0.1:8000
```

You should see the To-Do app running. ✅

---

## Features

- ✅ Add a new to-do item using a form
- ✅ View all to-do items in a list
- ✅ Mark any item as completed (it gets a strikethrough + green style)
- ✅ Undo completion
- ✅ Delete items
- ✅ Shows count of completed vs total tasks

---

## Project Structure

```
todo-app/
├── app/
│   ├── Http/Controllers/TodoController.php   ← handles all logic
│   └── Models/Todo.php                       ← database model
├── database/
│   └── migrations/                           ← creates the todos table
├── resources/
│   └── views/todos/index.blade.php           ← the HTML page
├── routes/
│   └── web.php                               ← all URL routes
├── .env.example                              ← environment config template
├── prompts.md                                ← AI prompts documentation
└── README.md                                 ← this file
```

---

## Troubleshooting

**Error: `php artisan` not found**
→ Make sure PHP is installed and added to your system PATH.

**Error: Class not found after composer install**
→ Run `php artisan config:clear` and `php artisan cache:clear`

**SQLite error: database does not exist**
→ Make sure you ran `touch database/database.sqlite` before migrating.

**Port 8000 already in use**
→ Use a different port: `php artisan serve --port=8001`
