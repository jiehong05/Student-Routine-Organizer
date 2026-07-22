# Phase 9 — Forgot Password

## Status

Planned

---

# Objective

Implement a simplified Forgot Password feature for unauthenticated users.

This feature allows users to reset their password by verifying their registered email address directly against the database.

The implementation is intentionally simplified for the Exercise Tracker project and does **NOT** use email delivery, reset tokens, OTP, or external services.

The user interface must remain consistent with the existing Bootstrap modal design used throughout the project.

---

# Entry Point

Location:

Home

↓

Login Modal

↓

Forgot Password?

Clicking **Forgot Password?** should:

1. Close the Login Modal.
2. Open the Forgot Password Modal.

There must never be two Bootstrap modals displayed at the same time.

---

# Login Modal

The Login Modal should include a small "Forgot Password?" link.

Suggested layout:

```
Email

Password

                     Forgot Password?

            [ Login ]
```

Requirements:

- Small font size
- Bootstrap link style
- Right aligned
- Positioned below the Password field
- Positioned above the Login button

---

# Forgot Password Modal

```
--------------------------------------

        Forgot Password

--------------------------------------

Email

New Password              👁

Confirm Password          👁

--------------------------------------

[ Cancel ]   [ Reset Password ]

--------------------------------------
```

The modal should visually match:

- Login Modal
- Edit Profile Modal
- Change Password Modal

---

# Input Fields

## Email

Required.

The email must exist in the users table.

---

## New Password

Required.

Minimum:

8 characters.

---

## Confirm Password

Required.

Must exactly match the New Password.

---

# Show / Hide Password

Provide independent Show / Hide Password toggles for:

- New Password
- Confirm Password

Each eye icon controls only its corresponding input field.

---

# Validation

Validation occurs only after clicking:

Reset Password

Do NOT perform live validation while typing.

---

## Email

Required.

If empty:

Email is required.

If the email does not exist:

Email address not found.

---

## New Password

Required.

Minimum:

8 characters.

If invalid:

Password must be at least 8 characters.

---

## Confirm Password

Required.

Must match the New Password.

If invalid:

Passwords do not match.

---

## Prevent Password Reuse

The new password must not be identical to the user's existing password.

Use:

password_verify()

to compare the entered password with the current password hash.

If identical:

New password must be different from the current password.

---

# Security

Do NOT ask for the current password.

Forgot Password is intended for users who no longer remember their password.

Store the new password using:

password_hash(
    PASSWORD_DEFAULT
)

Do NOT store passwords in plain text.

---

# Successful Reset

If validation succeeds:

- Update the password.
- Display a Bootstrap success alert.

Message:

Password reset successfully.

Then automatically:

1. Close the Forgot Password Modal.
2. Reopen the Login Modal.
3. Automatically populate the Email field using the email entered during the reset.
4. Leave the Password field empty.

The user only needs to enter the new password to log in.

---

# Cancel Behaviour

If the user clicks:

Cancel

The Forgot Password Modal should close.

Immediately reopen the Login Modal.

This provides a smoother user experience.

---

# Validation User Experience

If validation fails:

- Keep the Forgot Password Modal open.
- Preserve the Email field.
- Clear both password fields.
- Display the appropriate Bootstrap validation message.

The user should not need to reopen the modal.

---

# Authentication

Forgot Password must be available to guests.

Users do NOT need to log in before using this feature.

---

# Existing Features

Do NOT modify:

- Registration
- Login
- Logout
- Authentication Flow
- Profile
- Edit Profile
- Change Password
- Dashboard
- Exercise
- Share
- Admin

unless required to integrate the Forgot Password feature.

---

# Database

Do NOT add any new tables.

Do NOT add any new columns.

Continue using:

users.password

---

# Not Included

This phase does NOT implement:

- Email Delivery
- SMTP
- PHPMailer
- Reset Tokens
- Token Expiration
- OTP Verification
- Security Questions
- Password Strength Meter
- Admin Reset User Password

These features belong to future enhancements and are intentionally excluded from this project.

---

# UI Requirements

Reuse the existing Bootstrap design language.

Reuse the existing Bootstrap Modal styling.

Reuse Bootstrap Alerts for:

- Success
- Validation errors

Ensure the Forgot Password modal has the same appearance and spacing as the existing account-related modals.

---

# Testing Checklist

## Forgot Password Link

□ Forgot Password link appears in the Login Modal

□ Clicking the link closes the Login Modal

□ Forgot Password Modal opens correctly

---

## Validation

□ Email required

□ Email not found

□ New Password required

□ Password fewer than 8 characters

□ Confirm Password required

□ Passwords do not match

□ New Password equals current password

---

## Successful Reset

□ Password updated successfully

□ Success alert displayed

□ Forgot Password Modal closes automatically

□ Login Modal opens automatically

□ Email automatically populated

□ Password field remains empty

---

## Verification

□ Login succeeds using the new password

□ Login fails using the old password

---

## Regression Testing

Verify the following continue working correctly:

□ Login

□ Logout

□ Registration

□ Profile

□ Edit Profile

□ Change Password

□ Dashboard

□ Exercise

□ Share

□ Admin

No PHP warnings.

No JavaScript errors.

No database schema changes.

---

# Deliverables

Implementation should include:

- Forgot Password link in the Login Modal
- Forgot Password Bootstrap Modal
- Email verification against the database
- New Password validation
- Confirm Password validation
- Password reuse prevention
- Password hashing
- Bootstrap Alerts
- Automatic return to the Login Modal
- Automatic Email prefill after successful reset
- Regression testing