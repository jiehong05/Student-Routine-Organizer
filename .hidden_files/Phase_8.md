# Phase 8 — Change Password

## Status

Planned

---

# Objective

Implement a secure Change Password feature for authenticated users.

This phase allows users to change their own password without affecting other account features.

The implementation must follow the existing Bootstrap design language and remain consistent with the Profile module.

This phase only covers Change Password.

It does NOT include Forgot Password, Password Reset via Email, OTP verification, or Password Strength Meter.

---

# Entry Point

Location:

My Profile

↓

Account Information

↓

Change Password

Clicking the button should open a Bootstrap Modal.

Do NOT create a separate page.

---

# Modal Layout

```
-------------------------------------

        Change Password

-------------------------------------

Current Password      👁

New Password          👁

Confirm Password      👁

-------------------------------------

[ Cancel ]   [ Update Password ]

-------------------------------------
```

The layout should visually match the existing Edit Profile modal.

---

# Password Fields

Three password fields are required.

## Current Password

Required.

Must match the user's existing password.

Use:

password_verify()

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

Each password field must include an independent eye icon.

Supported fields:

- Current Password
- New Password
- Confirm Password

Each eye icon only controls its own field.

Behaviour:

password

↓

text

↓

password

---

# Validation

The following validations occur only after the user clicks:

Update Password

No live validation while typing.

---

## Current Password

Required.

If incorrect:

Current password is incorrect.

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

Must match New Password.

If invalid:

Passwords do not match.

---

## Prevent Password Reuse

The new password must not be identical to the current password.

If identical:

New password must be different from the current password.

---

# Security

Passwords must never be stored as plain text.

Verify the current password using:

password_verify()

Store the new password using:

password_hash(
    PASSWORD_DEFAULT
)

Only the authenticated user may change their own password.

Administrators cannot change another user's password in this phase.

---

# Successful Update

If validation succeeds:

Update the password.

Display a Bootstrap success alert.

Message:

Password updated successfully.

Automatically close the modal.

Keep the user logged in.

Do NOT force logout.

Do NOT require another login.

---

# UI

Reuse the existing Bootstrap styling.

Reuse the existing Bootstrap Modal style.

Use Bootstrap Alerts for:

- Success
- Validation errors

The Change Password modal should have a consistent appearance with the Edit Profile modal.

---

# Existing Features

Do NOT modify:

- Registration
- Login
- Logout
- Authentication Flow
- Profile
- Edit Profile
- Phone Number
- Dashboard
- Exercise
- Share
- Admin

unless absolutely necessary.

---

# Database

Do NOT add any new columns.

Continue using:

users.password

---

# Not Included

This phase does NOT implement:

- Forgot Password
- Password Reset Email
- Email Verification
- OTP Verification
- Password Strength Meter
- Live Password Validation
- Admin Reset User Password

These features belong to future phases.

---

# Testing Checklist

## Validation

□ Current Password required

□ Current Password incorrect

□ New Password required

□ New Password fewer than 8 characters

□ Confirm Password required

□ Passwords do not match

□ New Password equals Current Password

---

## Successful Update

□ Password updated successfully

□ Success alert displayed

□ Modal closes automatically

□ User remains logged in

---

## Verification

□ Logout manually

□ Login using the new password

□ Old password no longer works

---

## Regression Testing

Verify that the following continue working correctly:

□ Login

□ Logout

□ Registration

□ Profile

□ Edit Profile

□ Dashboard

□ Exercise

□ Share

□ Admin

---

# Deliverables

Implementation should include:

- Change Password Bootstrap Modal
- Current Password verification
- Password hashing
- Password update
- Show / Hide Password
- Bootstrap Alerts
- Validation
- Regression testing