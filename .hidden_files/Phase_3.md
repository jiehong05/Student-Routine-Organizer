# Phase 3 – Authentication System

## Objective

Implement the complete authentication system for the Exercise Tracker module.

This phase connects the frontend authentication UI with the MySQL database created in Phase 2.

The goal is to allow users to register, login, logout, and maintain authenticated sessions securely.

---

# Scope

This phase includes:

- Database Connection
- User Registration
- User Login
- User Logout
- Session Management
- Route Protection
- Authentication Validation
- Bootstrap Alert Messages

Do NOT implement Exercise CRUD, Dashboard statistics, Sharing, Admin Management, or Profile editing in this phase.

---

# Step 3.1 – Database Connection

## Requirements

Create a centralized reusable PDO database connection.

Requirements:

- Use PDO
- Connect to exercise_tracker_db
- UTF-8 charset
- PDO Exception Mode
- Disable Emulated Prepared Statements
- Single reusable database connection
- Follow existing MVC project structure
- Do not duplicate connection code

---

# Step 3.2 – User Registration

## Register Form

Fields:

Required

- First Name
- Last Name
- Email
- Password
- Confirm Password
- Gender
- Date of Birth
- Height
- Weight

Optional

- Target Weight

---

## Validation

Implement validation for:

First Name

- Required

Last Name

- Required

Email

- Required
- Valid email format
- Must be unique

Password

- Required
- Minimum 8 characters

Confirm Password

- Must match Password

Height

- Required
- Numeric
- Positive value

Weight

- Required
- Numeric
- Positive value

Target Weight

- Optional
- Numeric if provided

Gender

- Required

Date of Birth

- Required

---

## Password Storage

Passwords MUST be stored using:

password_hash()

Never store plain text passwords.

---

## Registration Flow

User

↓

Open Register Modal

↓

Fill Form

↓

Frontend Validation

↓

Backend Validation

↓

Check Email Exists

↓

password_hash()

↓

Insert into users table

↓

Registration Successful

↓

Close Register Modal

↓

Automatically Open Login Modal

↓

User Login

---

## Registration Success Message

Display a Bootstrap Success Alert inside the modal.

Example:

Registration successful!

Please login to continue.

Do NOT use JavaScript alert().

---

## Email Already Exists

Display Bootstrap Danger Alert.

Example:

This email address is already registered.

Do not expose SQL errors.

---

# Step 3.3 – User Login

Login using:

- Email
- Password

---

## Login Process

User

↓

Enter Email & Password

↓

Find User by Email

↓

password_verify()

↓

Create Session

↓

Redirect Dashboard

---

## Login Failure

Stay inside Login Modal.

Display Bootstrap Danger Alert.

Example:

Invalid email or password.

Do NOT refresh the page unnecessarily.

---

# Step 3.4 – Session Management

After successful login create:

$_SESSION['user_id']

$_SESSION['role']

$_SESSION['full_name']

full_name should be created by combining:

first_name + " " + last_name

Example:

Lim Zhi Hui

Dashboard should display:

Welcome Back, Lim Zhi Hui

Do not concatenate names repeatedly throughout the project.

---

# Step 3.5 – Logout

Logout should:

Destroy Session

↓

Redirect Home

↓

User becomes Guest

---

# Step 3.6 – Route Protection

Guest users

Cannot access:

- Dashboard
- Profile
- Exercise pages
- Future authenticated pages

If a guest attempts to access a protected page:

Redirect to Home

Automatically open Login Modal.

---

Logged-in users

Should NOT access:

- Login page
- Register page

Redirect them to Dashboard instead.

---

# Authentication UI

Keep existing Bootstrap Modals.

Do NOT replace with standalone pages.

Maintain:

- Login Modal
- Register Modal

---

# Alerts

Use Bootstrap Alerts.

Success

Green

Registration successful!

Please login to continue.

Danger

Red

Invalid email or password.

Danger

Red

This email address is already registered.

No browser alert().

---

# Code Quality

Requirements:

- MVC architecture
- Reusable functions
- Prepared Statements
- Clean code
- No duplicated logic
- Secure password handling
- Consistent coding style

---

# Out of Scope

Do NOT implement:

- Exercise CRUD
- Dashboard statistics
- Sharing
- Admin Panel
- Forgot Password
- Reset Password
- Email Verification
- Remember Me
- Google Login
- Change Password
- Profile Editing

These belong to later phases.

---

# Testing

Verify:

✓ Register stores user in MySQL

✓ Password is hashed

✓ Duplicate email is rejected

✓ Login succeeds with correct credentials

✓ Login fails with incorrect credentials

✓ Session is created

✓ Logout destroys session

✓ Dashboard displays full name

✓ Guests cannot access protected pages

---

# Notion

Update the Development Log after completion.

---

# Stop

Stop after completing Phase 3.

Provide:

- Files created
- Files modified
- Backend implementation summary
- Session implementation
- Validation summary
- Authentication flow summary
- Testing performed

Wait for approval before starting Phase 4.