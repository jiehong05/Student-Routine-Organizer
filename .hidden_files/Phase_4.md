# Phase 4 – User Exercise Management (Step 4.1)

## Objective

Implement the first version of the Exercise Management module.

This phase only focuses on allowing authenticated users to create and view their own exercise records from the Dashboard.

Do NOT implement any features outside this scope.

---

# Scope

Included:

- Dashboard Exercise Section
- Add Exercise
- View Exercise Records
- Bootstrap Modal
- Bootstrap Alerts
- Automatic Duration Calculation
- Current User Records Only

Not Included:

- Edit Exercise
- Delete Exercise
- Share Exercise
- Admin Features
- Statistics
- Search
- Filter
- Export
- Import

---

# Dashboard

Do NOT create a new Exercise page.

All Exercise functionality must be displayed inside the existing Dashboard page.

The Dashboard should contain:

Welcome Back

↓

+ Add Exercise Button

↓

Exercise Records Table

---

# Add Exercise

Clicking:

+ Add Exercise

opens a Bootstrap Modal.

Do NOT navigate to another page.

---

# Exercise Fields

Required

- Exercise Type
- Exercise Date
- Start Time
- End Time

Optional

- Distance (km)
- Calories Burned

---

# Exercise Type

Use a dropdown list.

Available options:

- Walking
- Running
- Cycling
- Swimming
- Gym Workout
- Yoga
- Other

Do NOT use a free text input.

---

# Duration

The user must NOT manually enter Duration.

The system must automatically calculate Duration using:

End Time - Start Time

Store the calculated duration into the database.

---

# Exercise Records

Display only the currently logged-in user's records.

Do NOT display records belonging to other users.

---

# Table Columns

Display:

- Exercise Date
- Exercise Type
- Start Time
- End Time
- Duration
- Distance
- Calories

No Edit button.

No Delete button.

No Share button.

---

# Validation

Required:

- Exercise Type
- Exercise Date
- Start Time
- End Time

Validation:

- End Time must be later than Start Time.
- Distance must be numeric if entered.
- Calories must be numeric if entered.

Display Bootstrap Alerts for validation errors.

Do NOT use browser alert().

---

# Database

Use the existing exercises table.

Do NOT modify the database schema.

Do NOT add new columns.

---

# Security

Users must only be able to create and view their own exercise records.

Always associate new exercise records with the currently logged-in user.

---

# UI

Continue using Bootstrap 5.

Maintain the same design language as the rest of the application.

Do NOT redesign the Dashboard.

---

# Code Quality

- Follow MVC architecture.
- Reuse existing project structure.
- Follow PSR-12 where applicable.
- Use prepared statements.
- Avoid duplicate code.
- Do NOT introduce unnecessary files.
- Keep the implementation simple and maintainable.

---

# Testing

Verify:

✓ Add Exercise

✓ Automatic Duration Calculation

✓ Exercise saved into database

✓ Exercise displayed in Dashboard

✓ Only current user's records are shown

✓ Validation messages

---

# Completion

After completing Step 4.1:

- Stop implementation.
- Update the Development Log in Notion.
- List all created and modified files.
- Describe the testing performed.
- Wait for approval before continuing to the next step.