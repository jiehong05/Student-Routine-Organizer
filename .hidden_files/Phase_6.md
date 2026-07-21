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

Reuse the existing database structure.

Use the existing:

- role ENUM('user','admin')
- date_of_birth

Do NOT add:

- role VARCHAR
- age column
- fitness_goal column

Requirements:

- Existing users remain unchanged.
- Administrator accounts are assigned manually in the database.
- Do NOT create an Admin Registration page.

---

# 6.2 Navigation

Display the Admin menu ONLY when:

role = admin

Maintain the existing navigation layout.

Only administrators should see the Admin menu.

---

# 6.3 Admin Routes

Create:

/admin

Additional routes:

/admin/view?id={id}

/admin/edit?id={id}

/admin/delete

Requirements:

- View → GET
- Edit → GET + POST
- Delete → POST

Guest users:

Redirect to Login.

Normal users:

Redirect to Dashboard.

Do NOT create a 403 page.

---

# 6.4 Admin Dashboard

Create a Bootstrap Dashboard.

Display:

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
- Reports

---

# 6.5 User Management

Display all registered users.

Use a Bootstrap Table.

Sort:

ORDER BY id DESC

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

- No Search
- No Filter
- No Pagination

---

# 6.6 View User

Display user information in read-only mode.

Display:

- First Name
- Last Name
- Full Name
- Email
- Gender
- Date of Birth
- Calculated Age
- Height
- Weight
- Total Exercise Records

Age must be calculated dynamically using Date of Birth.

No editing is allowed.

---

# 6.7 Edit User

Allow administrators to edit ONLY:

- First Name
- Last Name
- Email
- Gender
- Date of Birth
- Height
- Weight

Administrators must NOT edit:

- Password
- Role

Use Bootstrap Forms.

Validation:

First Name

- Required
- Maximum 100 characters

Last Name

- Required
- Maximum 100 characters

Email

- Required
- Valid email format
- Must remain unique

Date of Birth

- Required
- Valid date

Height

- Required
- Numeric
- Greater than 0

Weight

- Required
- Numeric
- Greater than 0

Gender

- Existing validation

---

# 6.8 Delete User

Display a Bootstrap Confirmation Modal.

Example:

Delete this user?

This action cannot be undone.

[Cancel]    [Delete]

When confirmed:

Delete:

- User
- All related exercise records

Use existing database cascade relationships.

Administrators:

- Cannot delete themselves.
- Cannot delete another administrator.

Display:

"You cannot delete your own administrator account."

when self-delete is attempted.

---

# 6.9 Security

Only administrators may access:

- Admin Dashboard
- User Management
- View User
- Edit User
- Delete User

Always verify:

- Authentication
- Administrator role

Never trust URL parameters.

Always validate permissions on the server side.

Use Prepared Statements.

Escape all output.

CSRF protection is NOT required in this phase.

---

# 6.10 Dashboard Statistics

Display:

- Total Users
- Total Exercises
- Shared Exercises

Total Users includes administrators.

Statistics are read-only.

---

# Success Messages

Edit

User updated successfully.

Delete

User deleted successfully.

Validation

Email already exists.

Error

Unable to update user.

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

Recommended button colours:

View

btn-primary

Edit

btn-warning

Delete

btn-danger

The Admin Panel should visually match the rest of the application.

---

# Deliverables

## Create

- AdminController.php
- admin.php
- Admin Dashboard View

## Modify

- User Model
- Navigation
- Routes

Modify only the files necessary for this phase.

---

# Out of Scope

Do NOT implement:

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

These features may be implemented in future phases.