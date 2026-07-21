# Exercise Tracker System - Development Blueprint

## Project Overview

This project is part of the **Student Routine Organizer** group assignment for the course **UCCD3243 Server-Side Web Application Development**.

Each group member is responsible for one module.

This repository is only responsible for the **Exercise Tracker Module**, while still integrating with the shared authentication system and database.

The system must be developed using:

- PHP 8.x
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- MySQL
- PDO
- XAMPP

Do NOT use:

- Laravel
- React
- Vue
- Node.js
- Tailwind CSS
- Docker
- Composer packages unless absolutely necessary

The project must run directly inside XAMPP using localhost.

---

# Development Principles

Follow these principles throughout the entire project.

- Clean Code
- Responsive UI
- Mobile Friendly
- Bootstrap Components
- MVC Architecture
- Reusable Components
- Secure Coding
- Prepared Statements
- Session Authentication
- Password Hashing
- Input Validation
- Error Handling

---

# Technology Stack

## Front-End

- HTML5
- CSS3
- Bootstrap 5
- Bootstrap Icons
- JavaScript
- Chart.js

## Back-End

- PHP 8.x

## Database

- MySQL
- phpMyAdmin
- PDO

## Server

- XAMPP Apache

## IDE

- VS Code

## Version Control

- Git
- GitHub

---

# Architecture

Use a simple MVC architecture.

Presentation Layer

Views

↓

Business Logic Layer

Controllers

↓

Data Layer

Models

↓

MySQL Database

---

# Folder Structure

Exercise_Tracker_System/

    app/
        config/
        controllers/
        models/
        views/
        middleware/
        helpers/

    public/
        css/
        js/
        images/
        uploads/

    database/
        schema.sql
        seed.sql

    docs/

    README.md

    index.php

---

# User Roles

There are only TWO roles.

## User

Permissions

- Register
- Login
- Logout
- View Dashboard
- CRUD own Exercise Records
- Edit own Profile
- Share Exercise Records
- View Shared Records

Cannot

- View other users
- Edit other users
- Delete other users

---

## Admin

Permissions

- Login
- View Dashboard
- View All Users
- Edit User
- Delete User
- View System Summary

Admin does NOT manage exercise records.

---

# Authentication

The system must support

Register

↓

Login

↓

Dashboard

↓

Logout

Requirements

- PHP Session
- Password Hashing
- Prepared Statements
- Remember Login (optional)
- Session Timeout
- Unauthorized Access Protection

If a user attempts to access protected pages without logging in,

Automatically redirect to Home Page

Open Login Modal

Do NOT display 403 page.

---

# Landing Page

The application always starts at

Home Page

No user is logged in.

Top Navigation

Home

About

Login

Register

Hero Section

Modern Fitness Design

Call To Action Button

Dashboard Preview

Feature Cards

Footer

---

# Login

Login must be displayed using Bootstrap Modal.

Do NOT create a separate login page.

Features

Email

Password

Remember Me

Forgot Password (optional)

Validation

Bootstrap Alerts

---

# Register

Register should also use Bootstrap Modal.

Fields

Name

Email

Password

Confirm Password

Height

Weight

Validation

Duplicate Email

Password Matching

Required Fields

---

# Dashboard

After login

Display

Welcome Message

Current Date

Summary Cards

Recent Exercise

Weekly Chart

Quick Access Buttons

Dashboard Cards

Total Exercises

Total Calories

Total Distance

Weekly Sessions

Chart

Chart.js

Recent Exercise

Latest 5 Records

Quick Access

Exercise

Profile

Share

Logout

---

# User Profile

Fields

Name

Email

Password

Height

Weight

User can edit

Name

Password

Height

Weight

Email should remain read-only after registration.

No profile picture is required.

---

# Exercise Module

The Exercise Module is the core module.

Support Full CRUD.

Functions

Create Exercise

View Exercise

Edit Exercise

Delete Exercise

Search

Filter

Sort

Pagination

---

# Exercise Fields

Exercise ID

User ID

Activity Type

Exercise Date

Start Time

End Time

Duration

Distance

Calories

Location

Intensity

Notes

Created At

Updated At

---

# Activity Types

Dropdown

Running

Walking

Cycling

Swimming

Gym Workout

Yoga

Basketball

Football

Badminton

Hiking

Dance

Others

---

# Distance

Unit

Kilometres (km)

---

# Duration

Automatically calculate

Duration

=

End Time

-

Start Time

Read Only

---

# Calories

Automatically calculate

Calories

=

MET

×

Weight

×

Duration (hours)

Weight comes from User Profile.

Calories cannot be edited manually.

---

# Intensity

Dropdown

Low

Medium

High

---

# Search

Allow searching by

Activity Type

Location

Notes

---

# Filter

Allow filtering by

Date

Activity Type

Intensity

---

# Sort

Newest

Oldest

Calories

Distance

Duration

---

# Pagination

Bootstrap Pagination

10 records per page

---

# Sharing

Users can share an exercise record with another registered user.

Owner

Can

View

Edit

Delete

Share

Shared User

Can only

View

Cannot

Edit

Delete

Share Again

---

# Admin Dashboard

Display

Total Users

Total Exercises

Total Calories

Newest Users

Recent Activities

Admin Functions

View Users

Edit Users

Delete Users

System Summary

---

# Database Tables

users

exercise_records

shared_records

activity_types

---

# users

id

name

email

password

height

weight

role

created_at

updated_at

---

# exercise_records

id

user_id

activity_type_id

exercise_date

start_time

end_time

duration

distance

calories

location

intensity

notes

created_at

updated_at

---

# activity_types

id

name

met_value

---

# shared_records

id

exercise_id

owner_id

shared_user_id

created_at

---

# Validation Rules

Register

Unique Email

Password Confirmation

Required Fields

Exercise

Distance > 0

End Time > Start Time

Date Required

Activity Required

Profile

Height > 0

Weight > 0

---

# Security

Use

Prepared Statements

Password Hash

Session Authentication

Server-side Validation

Client-side Validation

Escape HTML Output

Prevent SQL Injection

Prevent XSS

Prevent Direct URL Access

---

# UI Style

Modern Website

Top Navigation

Bootstrap Cards

Rounded Corners

Gradient Hero

Large Buttons

Icons

Responsive Design

White Space

Soft Shadows

Do NOT use

AdminLTE

Sidebar Navigation

Old Bootstrap Theme

---

# Color Palette

Primary

Blue

Secondary

White

Accent

Green

Danger

Red

Background

Light Grey

Cards

White

---

# Responsive

Desktop

Tablet

Mobile

Bootstrap Grid

---

# Coding Standards

Use

camelCase

for variables

PascalCase

for classes

One controller per module

One model per table

Reusable helper functions

Keep controllers clean

Separate HTML and PHP

---

# Git Branches

main

develop

feature/exercise

feature/dashboard

feature/profile

feature/admin

---

# Commit Format

feat:

fix:

style:

docs:

refactor:

test:

---

# Development Phases

## Phase 0

Project Setup

- Create Repository
- Create Folder Structure
- Create README
- Configure XAMPP
- Configure Database

---

## Phase 1

Landing Page

- Navbar
- Hero
- Cards
- Footer

---

## Phase 2

Authentication UI

- Login Modal
- Register Modal
- Validation

---

## Phase 3

Database

- users
- activity_types
- exercise_records
- shared_records

---

## Phase 4

Authentication

- Register
- Login
- Session
- Logout

---

## Phase 5

Exercise CRUD

- List
- Add
- View
- Edit
- Delete
- Search
- Filter
- Sort
- Pagination

---

## Phase 6

Dashboard

- Cards
- Recent Exercise
- Chart.js
- Statistics

---

## Phase 7

Sharing

- Share Record
- View Shared Record
- Permission Checking

---

## Phase 8

Profile

- View
- Edit
- Update Password
- Update Height
- Update Weight

---

## Phase 9

Admin

- View Users
- Edit User
- Delete User
- Summary Dashboard

---

## Phase 10

Testing

- Authentication
- CRUD
- Dashboard
- Sharing
- Responsive
- Error Handling

---

## Phase 11

Final QA

- Bug Fix
- UI Polish
- Documentation
- Final Testing
- ZIP Packaging

---

# Codex Instructions

When implementing this project:

- Complete only ONE phase at a time.
- Do NOT skip phases.
- Keep code modular.
- Follow MVC architecture.
- Use Bootstrap 5 only.
- Use PDO for all database operations.
- Use prepared statements.
- Never hardcode credentials.
- Always separate controller, model and view.
- Create reusable components whenever possible.
- Ensure every feature is fully tested before moving to the next phase.
- Maintain clean, readable, and well-commented code.

Do not redesign the project unless explicitly instructed. Follow this blueprint as the single source of truth throughout development.