# Phase 10 — Dashboard Enhancement (Final Prototype Version)

## Status

Planned

---

# Objective

Redesign and enhance the Dashboard to become the central overview page of the Exercise Tracker.

This phase completely replaces the previous Phase 10 implementation.

The Dashboard should provide users with a clean, modern, responsive, and informative overview of their fitness progress while maintaining the existing Bootstrap design language.

This is the final Prototype Version.

---

# Important

This Phase 10 specification completely replaces the previous Phase 10.

The previous Dashboard implementation should NOT be used as the design reference.

Only this specification should be followed.

---

# Scope

This phase includes:

- Hero Section
- Dashboard Summary Cards
- Weekly Progress
- Recent Activities
- Exercise Records
- Empty State
- Responsive Dashboard Layout
- Bootstrap UI Enhancement

---

# Dashboard Layout

The Dashboard should follow this layout.

```
Hero Section

↓

Summary Cards

↓

Weekly Progress

↓

Recent Activities

↓

Exercise Records
```

Each section should have consistent spacing.

The page should remain clean and easy to read.

---

# Hero Section

Display:

YOUR FITNESS OVERVIEW

Welcome Back, {User Name}

Small, consistent actions add up.
Keep showing up for the routine you are building.

TODAY

Current Date

Requirements:

- User Name should be loaded dynamically.
- Current Date should be generated dynamically.
- Reuse the existing Hero Section styling.
- No redesign required.

---

# Dashboard Summary Cards

Display four summary cards.

Each card should use a Bootstrap Icon.

Cards:

1. Today's Distance
2. Total Exercises
3. Total Distance
4. Current BMI

Only display the main value.

Do NOT display subtitles.

Examples:

Today's Distance

5.2 km

---

Total Exercises

36

---

Total Distance

215.8 km

---

Current BMI

22.4

---

# Summary Card Behaviour

Today's Distance

If no exercise has been recorded today:

Display:

0 km

---

Current BMI

If Height or Weight has not been completed:

Display:

-

---

# Weekly Progress

Display a weekly trend chart.

Use:

Chart.js

Chart Type:

Line Chart

---

# Chart Data

Load actual exercise data from the database.

Display only the most recent seven days.

---

# X-Axis

Display:

Mon

Tue

Wed

Thu

Fri

Sat

Sun

---

# Y-Axis

Distance (km)

---

# Tooltip

Display:

Day

Distance

Example:

Thursday

7 km

---

# Chart Height

Approximately 300px.

The chart should not dominate the page.

---

# Empty Weekly Progress

If there are no exercise records during the week,

display:

No exercise records this week.

Start your fitness journey today!

Do NOT display an empty chart.

---

# Recent Activities

Display a simple activity list.

This section is intended as a quick overview.

Display only the latest activities.

Each activity displays:

- Exercise Name
- Exercise Date
- Distance

Follow the existing dashboard design.

Do NOT use a table.

Do NOT display icons.

---

# Exercise Records

Display a complete Exercise Records table.

This section provides a detailed preview of the user's exercise history.

Display:

- Exercise Date
- Exercise Type
- Start Time
- End Time
- Duration
- Distance

Display records ordered:

Newest

↓

Oldest

---

# Exercise Records Behaviour

Do NOT limit the number of displayed records.

If many records exist,

display a vertical scrollbar.

The table should have a fixed height.

---

# Add Exercise Button

Display:

+ Add Exercise

Position:

Top-right corner of the Exercise Records section.

Clicking the button should navigate to the Exercise page.

---

# Empty Exercise Records

If no exercise records exist,

display:

No exercise records yet.

Start your fitness journey today.

Display:

Add Exercise

button.

---

# Responsive Design

Desktop

Display all sections comfortably.

---

Tablet

Cards wrap automatically.

---

Mobile

All sections stack vertically.

Tables should remain usable.

---

# UI Requirements

Reuse Bootstrap Cards.

Reuse Bootstrap Shadows where appropriate.

Reuse Bootstrap spacing utilities.

Reuse Bootstrap typography.

Maintain consistency with:

- Home
- Profile
- Exercise
- Share
- Admin

---

# Existing Features

Do NOT modify:

- Login
- Register
- Logout
- Forgot Password
- Change Password
- Profile
- Exercise CRUD
- Share
- Admin

unless required for Dashboard integration.

---

# Database

Do NOT add new tables.

Do NOT add new columns.

Read all data from the existing database.

---

# Not Included

This phase does NOT implement:

- Monthly Progress
- Goal Tracking
- Achievement Badges
- Calories Analysis
- Exercise Streaks
- Dark Mode
- AI Recommendations
- Quick Action Buttons

These may be considered in future phases.

---

# Testing Checklist

## Hero Section

□ User name displays correctly.

□ Current date displays correctly.

---

## Summary Cards

□ Today's Distance displays correctly.

□ Today's Distance displays 0 km if no exercise today.

□ Total Exercises displays correctly.

□ Total Distance displays correctly.

□ Current BMI displays correctly.

□ Current BMI displays "-" if unavailable.

---

## Weekly Progress

□ Chart loads correctly.

□ Chart displays the latest seven days.

□ Tooltip works correctly.

□ Empty State displays correctly.

---

## Recent Activities

□ Latest activities display correctly.

□ Correct ordering.

---

## Exercise Records

□ Records display correctly.

□ Correct ordering.

□ Scrollbar appears when necessary.

□ Add Exercise button works.

□ Empty State displays correctly.

---

## Responsive

□ Desktop layout correct.

□ Tablet layout correct.

□ Mobile layout correct.

---

## Regression Testing

Verify the following continue working correctly:

□ Login

□ Register

□ Logout

□ Forgot Password

□ Change Password

□ Profile

□ Exercise CRUD

□ Share

□ Admin

No PHP warnings.

No JavaScript errors.

No database schema changes.

---

# Deliverables

Implementation should include:

- Hero Section
- Dashboard Summary Cards
- Weekly Progress Line Chart
- Recent Activities
- Exercise Records Table
- Add Exercise Button
- Empty State
- Responsive Dashboard
- Bootstrap UI Enhancement

---

# Prototype Notice

This Dashboard is the Final Prototype Version.

Future phases may improve colours, spacing, typography, chart styling, animations, and overall UI polish without changing the core functionality.