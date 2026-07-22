# Phase 7 – Profile Management

## Objective

Implement a complete **Profile Management** module for authenticated users.

This phase ONLY focuses on user profile management.

Do NOT implement:

- Change Password
- Forgot Password
- Email Verification
- Two-Factor Authentication
- Avatar Upload

These features will be implemented in later phases.

---

# General Requirements

- Maintain the existing MVC architecture.
- Maintain the existing Bootstrap UI.
- Do not redesign the profile page.
- Do not break any existing functionality.
- Keep code clean, reusable, and consistent with the current project.

---

# 1. Profile Page

Update the current profile page.

## Header

Change:

```
User Profile
```

to:

```
My Profile
```

Reason:

This page belongs to the currently authenticated user.

"User Profile" should only be used in the Admin Panel when viewing another user's profile.

Keep:

```
YOUR PERSONAL SPACE

My Profile

Keep your details and fitness information up to date.
```

---

# 2. Avatar

The avatar should display **user initials only**.

Example:

```
LZH
```

Remove:

- Camera icon
- Upload avatar
- Edit avatar

Avatar upload will be implemented in a future enhancement.

Avatar initials must be generated automatically.

Examples:

```
Lim Zhi Hui
↓

LZH

John Tan
↓

JT
```

If the user changes their name, the initials must update automatically after saving.

---

# 3. Profile Information

Display the following information.

## Personal Information

- First Name
- Last Name
- Email (Read Only)
- Phone Number
- Gender
- Date of Birth
- Age (Automatically calculated)

---

## Fitness Information

Display:

- Height
- Weight
- Target Weight
- BMI (Automatically calculated)

BMI must NOT be stored in the database.

Always calculate dynamically.

---

## Account Information

Display:

- Role

Display values:

```
user
↓

Member

admin
↓

Administrator
```

---

# 4. Edit Profile

Clicking

```
Edit Profile
```

must open a **Bootstrap Modal**.

Do NOT navigate to another page.

---

Editable fields:

- First Name
- Last Name
- Phone Number
- Gender
- Date of Birth
- Height
- Weight
- Target Weight

Read-only fields:

- Email
- Password
- Role

Reason:

Users cannot change their own email address.

Only administrators may edit a user's email through the Admin Panel.

---

# 5. Validation

Implement complete server-side validation.

## First Name

- Required
- Maximum 50 characters

---

## Last Name

- Required
- Maximum 50 characters

---

## Phone Number

- Required
- Digits only
- Between 8 and 15 digits

---

## Height

- Required
- Numeric
- Between 80 cm and 250 cm

---

## Weight

- Required
- Numeric
- Between 20 kg and 300 kg

---

## Target Weight

Optional.

If entered:

- Numeric
- Greater than 0

If left empty:

Store as NULL.

---

## Date of Birth

Cannot be a future date.

---

# 6. BMI

Calculate BMI automatically.

Formula:

```
BMI = Weight / (Height in metres)^2
```

Do NOT save BMI into the database.

Always calculate from the latest height and weight values.

---

# 7. Age

Calculate automatically from Date of Birth.

Do NOT store Age in the database.

---

# 8. Save Changes

When clicking

```
Save Changes
```

the system must:

1. Validate input.
2. Update database.
3. Refresh profile information.
4. Recalculate:
   - Age
   - BMI
   - Avatar initials
5. Display a success message.
6. Close the modal.

Success message:

```
Profile updated successfully.
```

---

# 9. Cancel

Clicking

```
Cancel
```

must close the modal without saving any changes.

---

# 10. Security

Users may ONLY edit their own profile.

Server-side validation must always verify the authenticated session.

Users must never be able to edit another user's profile by modifying URLs, IDs, or request parameters.

---

# 11. Existing Buttons

Ensure the following buttons work correctly.

## Edit Profile

- Opens the Bootstrap modal.

## Save Changes

- Saves the updated profile.

Do NOT implement Change Password in this phase.

That belongs to Phase 8.

---

# 12. Database

Add support for the following new field if it does not already exist:

```
phone_number
```

Update all necessary:

- Database schema
- User Model
- Controller
- INSERT queries
- UPDATE queries
- SELECT queries

so the phone number is fully integrated into the user profile.

---

# 13. Keep Existing Design

Do NOT redesign the page.

Keep:

- Bootstrap cards
- Current layout
- Existing styling

Only improve functionality.

---

# Expected Result

After completing Phase 7, the profile module should include:

✅ My Profile header

✅ Initial-based avatar

✅ Personal Information

✅ Fitness Information

✅ Account Information

✅ Phone Number support

✅ Automatic Age calculation

✅ Automatic BMI calculation

✅ Bootstrap Edit Profile Modal

✅ Complete server-side validation

✅ Session security

✅ Save Changes functionality

✅ Cancel functionality

Without affecting any other modules.

---

# Important

This phase should only implement Profile Management.

Do NOT implement:

- Change Password
- Forgot Password
- Email Verification
- Avatar Upload
- Other future enhancements

Those features will be implemented in subsequent phases.