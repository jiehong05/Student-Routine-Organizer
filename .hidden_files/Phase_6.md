# Phase 6 – Admin Panel

## Objective

Implement a simple Admin Panel that allows an administrator to manage registered users.

The Admin Panel is an internal management feature and must only be accessible by administrators.

Normal users must never be able to access any admin functionality.

This phase focuses only on user management and basic administration.

---

# Scope

This phase ONLY includes:

- Role-Based Access Control
- Admin Navigation
- Admin Dashboard
- User Management
- View User
- Edit User
- Delete User
- Basic Dashboard Statistics

Do NOT implement:

- Exercise Management
- Reports
- Charts
- Analytics
- Export
- Search
- Pagination
- Notifications
- Audit Log
- Multi-role
- System Settings
- Role Management
- Admin Registration

---

# 6.1 Database

Modify the existing users table.

Add ONE new column:

```sql
role VARCHAR(20) NOT NULL DEFAULT 'user'
```

Available values:

- user
- admin

Requirements:

- Existing users should automatically become `user`.
- The administrator account will be assigned manually in the database.
- Do NOT create an Admin Registration page.

---

# 6.2 Navigation

Display the Admin menu ONLY when:

```text
role = admin
```

Normal User Navigation:

- Home
- Dashboard
- Share
- Profile
- Logout

Administrator Navigation:

- Home
- Dashboard
- Share
- Profile
- Admin
- Logout

---

# 6.3 Admin Route

Create:

```
/admin
```

Create:

- AdminController.php
- admin.php

Requirements:

- Only administrators may access this route.
- If a normal user accesses `/admin`, redirect them to Dashboard.
- Do NOT create a 403 page.

---

# 6.4 Admin Dashboard

Create a simple Bootstrap Dashboard.

Display three statistics:

- Total Users
- Total Exercises
- Shared Exercises

Use Bootstrap Cards.

Below the statistics, display:

Manage Users

Do NOT include:

- Charts
- Graphs
- Analytics

---

# 6.5 User Management

Display all registered users.

Use a Bootstrap Table.

Sort:

```sql
ORDER BY id DESC
```

Columns:

- Full Name
- Email
- Role
- Action

Action buttons:

- View
- Edit
- Delete

Requirements:

- No Pagination
- No Search
- No Filter

---

# 6.6 View User

Display user information in read-only mode.

Display:

- Full Name
- Email
- Gender
- Age
- Height
- Weight
- Fitness Goal
- Total Exercise Records

No editing is allowed.

---

# 6.7 Edit User

Allow administrators to edit ONLY:

- Full Name
- Gender
- Age
- Height
- Weight
- Fitness Goal

Administrators must NOT edit:

- Email
- Password
- Role

Use Bootstrap Forms.

Validate all input.

---

# 6.8 Delete User

Display a Bootstrap Confirmation Modal.

Example:

Delete this user?

This action cannot be undone.

[Cancel]   [Delete]

When confirmed:

Delete:

- User
- All exercise records belonging to the user

Do NOT leave orphan exercise records.

Administrators must NOT delete themselves.

If an administrator attempts to delete their own account:

Display:

"You cannot delete your own administrator account."

---

# 6.9 Security

Only administrators may access:

- Admin Dashboard
- User Management
- View User
- Edit User
- Delete User

Always verify the logged-in user's role before executing any admin action.

Never trust URL parameters.

Always verify ownership and permissions on the server side.

---

# 6.10 Dashboard Statistics

Display:

- Total Users
- Total Exercises
- Shared Exercises

Statistics are read-only.

No charts.

No historical reports.

---

# UI Requirements

Maintain the existing application design.

Use:

- Bootstrap Cards
- Bootstrap Tables
- Bootstrap Forms
- Existing Colours
- Existing Typography
- Existing Responsive Layout

Recommended Bootstrap button colours:

- View → btn-primary
- Edit → btn-warning
- Delete → btn-danger

The Admin Panel should visually match the rest of the application.

---

# Deliverables

## Create

- AdminController.php
- admin.php
- Admin Dashboard View

## Modify

- User Model
- Database Schema
- Navigation
- Routes

Modify only files that are necessary.

---

# Out of Scope

The following features are NOT included in this phase:

- Exercise Management
- Exercise Editing by Admin
- Exercise Deletion by Admin
- Role Editing
- Admin Registration
- Search
- Pagination
- Reports
- Charts
- Analytics
- Export
- Notifications
- Audit Log
- System Settings
- Multiple Administrator Levels

These features may be implemented in future phases if required.