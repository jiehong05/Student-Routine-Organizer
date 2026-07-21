# Phase 2 – Step 2.1
## Database Setup (MySQL)

### Objective

Set up the MySQL database for the Exercise Tracker module using XAMPP phpMyAdmin.

This step ONLY creates the database and tables.

Do NOT implement Login, Register, CRUD, Sessions, or Backend logic yet.

---

## Database Name

exercise_tracker_db

---

## Create Tables

### 1. users

Columns:

- id (Primary Key, Auto Increment)
- first_name
- last_name
- email (Unique)
- password
- gender (Male/Female)
- date_of_birth
- height (cm)
- weight (kg)
- target_weight (kg, Nullable)
- role (user/admin)
- created_at
- updated_at

Notes:

- New registered users will always have role = user.
- Admin accounts will be created manually if needed.
- Password will later be stored using password_hash().

---

### 2. exercises

Columns:

- id (Primary Key, Auto Increment)
- user_id (Foreign Key → users.id)
- exercise_type
- exercise_date
- start_time
- end_time
- duration (Hours)
- distance (km, Nullable)
- calories
- created_at
- updated_at

Exercise Type should support:

- Running
- Walking
- Cycling
- Swimming
- Gym
- Yoga
- Hiking
- Badminton
- Football
- Basketball

Notes:

- Duration will later be calculated automatically.
- Calories will later be calculated automatically.
- Distance can be NULL.

---

### 3. shared_records

Columns:

- id (Primary Key, Auto Increment)
- exercise_id (Foreign Key → exercises.id)
- owner_id (Foreign Key → users.id)
- shared_with (Foreign Key → users.id)
- permission
- created_at

Notes:

- Permission only supports:
    - view

---

## SQL

Generate the SQL file required for these tables.

---

## Constraints

Implement:

- Primary Keys
- Foreign Keys
- Unique Email
- Nullable Target Weight
- Nullable Distance

---

## Scope

This step only prepares the database.

Do NOT:

- Connect PHP
- Create Models
- Build Authentication
- Build CRUD
- Implement Sessions

---

## Notion

Update the Development Log after completion.

---

## Stop

Stop after at each step and wait for my confirmation and I will ask to next step.