# prompts.md — AI-Assisted Development Log

**Project:** Laravel To-Do Application  
**Developer:** Gevorg Gevorgyan (Junior QA Engineer)  
**AI Tool Used:** Claude (claude.ai)  
**Date:** June 2025

---

## Overview

This file documents every step of building the Laravel To-Do app using AI assistance.
For each step I recorded the exact prompt I gave, a summary of the AI's response,
and notes on whether it worked or needed adjustments.

---

## Step 1 — Understanding what Laravel is

**My prompt:**
> "I am a Junior QA Engineer and I never built a Laravel app before. Can you explain what Laravel is and what files I need to create for a simple To-Do app?"

**AI response (summary):**
Claude explained that Laravel is a PHP framework that follows the MVC pattern (Model, View, Controller). For a simple To-Do app I would need:
- A **Model** to represent the todo item in the database
- A **Migration** to create the database table
- A **Controller** to handle the logic (add, complete, delete)
- A **View** (Blade template) to show the HTML page
- **Routes** to connect URLs to controller methods

**Did it work?**
Yes. This gave me a clear picture of the project structure before I started writing any code.

---

## Step 2 — Setting up the project

**My prompt:**
> "How do I install Laravel and create a new project? I am on Windows."

**AI response (summary):**
Claude gave me step-by-step instructions:
1. Install PHP 8.1+ from php.net
2. Install Composer from getcomposer.org
3. Run `composer create-project laravel/laravel todo-app`
4. Navigate into the folder: `cd todo-app`
5. Start the server: `php artisan serve`

**Did it work?**
Yes on the first try. The server started and I saw the default Laravel welcome page at `http://127.0.0.1:8000`.

---

## Step 3 — Creating the database migration

**My prompt:**
> "Create a Laravel migration for a todos table. It should have an id, a title (string), a boolean for is_completed, and timestamps."

**AI response (summary):**
Claude generated the migration file with `Schema::create('todos', ...)` using the correct column types. It also explained that `$table->boolean('is_completed')->default(false)` sets the default value to false (not completed) when a new item is created.

**Did it work?**
Yes. I ran `php artisan migrate` and the table was created without errors.

---

## Step 4 — Creating the Todo Model

**My prompt:**
> "Create a Laravel Eloquent model for the todos table. Include fillable fields and cast is_completed as boolean."

**AI response (summary):**
Claude created the `Todo` model with `$fillable` and `$casts` properties. It explained that `$fillable` prevents mass-assignment security issues, and `$casts` automatically converts the database integer (0/1) into a PHP boolean (true/false).

**Did it work?**
Yes, no issues.

---

## Step 5 — Creating the Controller

**My prompt:**
> "Create a Laravel controller called TodoController with these methods: index (show all todos), store (save new todo), toggle (mark as complete or incomplete), destroy (delete a todo)."

**AI response (summary):**
Claude generated the full controller. Key points:
- `index()` fetches all todos with `Todo::latest()->get()` and passes them to the view
- `store()` validates the input (title is required, max 255 chars) before saving
- `toggle()` flips the `is_completed` value using `!$todo->is_completed`
- `destroy()` deletes the record and redirects back

**Did it work?**
Almost. I had a small issue — the route for toggle used `GET` but Claude set it as `PATCH`. I asked Claude to explain why and it told me `PATCH` is the correct HTTP method for partial updates. I updated the HTML form to use `@method('PATCH')` and it worked.

**What I learned:**
HTML forms only support GET and POST natively. In Laravel, you use `@method('PATCH')` or `@method('DELETE')` inside a POST form to simulate other HTTP methods.

---

## Step 6 — Creating the Routes

**My prompt:**
> "Create the routes for the TodoController in web.php. I need: GET / for index, POST /todos for store, PATCH /todos/{todo}/toggle for toggle, DELETE /todos/{todo} for destroy."

**AI response (summary):**
Claude wrote the four routes using named routes (`->name('todos.index')` etc.), which makes it easy to reference them in Blade templates with `route('todos.store')`.

**Did it work?**
Yes, first try.

---

## Step 7 — Creating the Blade view

**My prompt:**
> "Create a Blade template for the todo list. It should have: a form to add new todos, a list that shows all todos, completed items should look visually different (strikethrough), and each item should have a Done and Delete button. Make it look clean and modern with inline CSS."

**AI response (summary):**
Claude created the full HTML/Blade view with:
- A form with CSRF token (`@csrf`) for security
- `@forelse` loop to display todos or show an empty state message
- Completed items styled with `text-decoration: line-through` and a green border
- Pending/Done badges on each item
- A stats line showing "X of Y completed"
- Clean modern design with purple primary color

**Did it work?**
Yes. The page looked good and all interactions worked correctly.

---

## Step 8 — Debugging: CSRF token error

**Problem I encountered:**
When I submitted the form, I got a `419 | Page Expired` error.

**My prompt:**
> "I am getting error 419 Page Expired in Laravel when I submit a form. Why?"

**AI response (summary):**
Claude explained that Laravel protects all forms from CSRF (Cross-Site Request Forgery) attacks. Every POST form must include `@csrf` which generates a hidden input with a token. Laravel checks this token when the form is submitted. I had forgotten to add `@csrf` to one of the delete forms.

**Fix:**
Added `@csrf` inside all `<form>` tags.

**Did it work after the fix?**
Yes, immediately.

---

## Step 9 — Adding the required comment

**My prompt:**
> "I need to add the comment '// I read the instructions' to all my PHP and Blade files. Which files need it and where should I put it?"

**AI response (summary):**
Claude listed all the files:
- `TodoController.php` → top of file after `<?php`
- `Todo.php` → top of file after `<?php`
- `web.php` → top of file after `<?php`
- Migration file → top of file after `<?php`
- `index.blade.php` → use Blade comment syntax `{{-- I read the instructions --}}`

**Did it work?**
Yes.

---

## Step 10 — Writing the README

**My prompt:**
> "Write a README.md for my Laravel To-Do app. Include: requirements, step-by-step setup instructions using SQLite, project structure overview, and a troubleshooting section."

**AI response (summary):**
Claude generated a clear README with all sections. It recommended using SQLite instead of MySQL to keep setup simple for reviewers (no database server needed).

**Did it work?**
Yes. The README is clear and easy to follow.

---

## Summary

| Step | Task | First Try? |
|------|------|-----------|
| 1 | Understanding Laravel structure | ✅ Yes |
| 2 | Project setup & installation | ✅ Yes |
| 3 | Migration | ✅ Yes |
| 4 | Model | ✅ Yes |
| 5 | Controller | ⚠️ Small fix needed (PATCH method) |
| 6 | Routes | ✅ Yes |
| 7 | Blade view | ✅ Yes |
| 8 | Debug CSRF error | ✅ Fixed with AI help |
| 9 | Adding required comment | ✅ Yes |
| 10 | README | ✅ Yes |

---

## Reflection

Using Claude as an AI assistant was very helpful, especially because I had no Laravel experience before this task. The AI did not just give me code — it explained *why* things work the way they do. For example, I now understand why CSRF protection exists, why we use PATCH instead of POST for updates, and how Eloquent models map to database tables.

As a QA engineer, I also noticed that the AI-generated code had good structure, but I still needed to read and understand every file before using it. Blindly copying code would have caused the CSRF bug to stay unnoticed longer.
