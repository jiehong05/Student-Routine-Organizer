# Phase 10 — Dashboard Enhancement (Prototype v1)

## Status

Planned

---

# Objective

Enhance the Dashboard to provide users with a clearer overview of their fitness progress.

This phase focuses on improving the Dashboard with summary statistics, weekly progress visualization, and recent activity while maintaining a clean and responsive user interface.

This is a Prototype (Version 1).

The design may be refined in future phases based on usability and visual review.

---

# Scope

This phase includes:

- Dashboard Summary Cards
- Weekly Progress Chart
- Recent Activities
- Empty State
- Responsive Improvements
- Dashboard UI Enhancement

---

# Dashboard Layout

Suggested layout:

```
------------------------------------------------------------

Dashboard

------------------------------------------------------------

+-------------+-------------+-------------+-------------+

Today's
Exercise

Total
Exercises

Total
Distance

Current
BMI

+-------------+-------------+-------------+-------------+

------------------------------------------------------------

+------------------------------+-------------------------+

Weekly Progress

(Line Chart)

Recent Activities

+------------------------------+-------------------------+

------------------------------------------------------------
```

The layout should be responsive on desktop, tablet, and mobile devices.

---

# Dashboard Summary Cards

Display four summary cards.

---

## Card 1

Today's Exercise

Display:

Today's total exercise sessions.

---

## Card 2

Total Exercises

Display:

Total number of exercise records.

---

## Card 3

Total Distance

Display:

Total accumulated distance.

Example:

125.6 km

---

## Card 4

Current BMI

Display:

The latest BMI calculated from the user's profile.

Display:

Normal

Overweight

Underweight

if appropriate.

---

# Weekly Progress

Display a weekly exercise trend.

Use:

Chart.js

Chart type:

Line Chart

---

# Data Source

The chart must use actual Exercise records from the database.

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

Display:

Distance (km)

---

# Tooltip

Hovering over a point should display:

Day

Distance

Example:

Thursday

7 km

---

# Empty Weekly Progress

If there are no exercise records for the week,

display a friendly message instead of an empty chart.

Example:

No exercise records this week.

Start your fitness journey today!

---

# Recent Activities

Display the five most recent exercise records.

Each item should display:

- Exercise Name
- Date
- Distance

Example:

Running

21 Jul 2026

5 km

---

# Empty Activities

If there are no exercise records,

display:

No recent activities.

---

# Responsive Design

The Dashboard must remain responsive.

Desktop:

Summary cards in one row.

Chart and Recent Activities displayed side-by-side.

Tablet:

Cards wrap automatically.

Chart above Recent Activities.

Mobile:

Everything stacked vertically.

---

# UI Requirements

Reuse existing Bootstrap components.

Use Bootstrap Cards.

Use Bootstrap spacing utilities.

Use Bootstrap typography.

Maintain a consistent appearance with:

- Dashboard
- Profile
- Exercise
- Share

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

Read data from the existing Exercise table and User profile.

---

# Not Included

This phase does NOT implement:

- Monthly Progress
- Calories Tracking
- Goal Tracking
- Achievement Badges
- Exercise Streaks
- Dark Mode
- Quick Action Buttons
- AI Recommendations

These features may be considered in future phases.

---

# Testing Checklist

## Summary Cards

□ Today's Exercise displays correctly.

□ Total Exercises displays correctly.

□ Total Distance displays correctly.

□ Current BMI displays correctly.

---

## Weekly Progress

□ Chart loads correctly.

□ Chart displays the latest seven days.

□ Tooltip works correctly.

□ Empty State displays when no data exists.

---

## Recent Activities

□ Latest five records displayed.

□ Correct ordering.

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

---

# Deliverables

Implementation should include:

- Dashboard Summary Cards
- Weekly Progress Line Chart (Chart.js)
- Recent Activities Panel
- Empty State
- Responsive Dashboard Layout
- Dashboard UI Enhancement
- Regression Testing

---

# Prototype Notice

This is Dashboard Prototype Version 1.

The primary goal is to build a functional and visually clean dashboard.

After implementation, the Dashboard will be reviewed.

If necessary, layout, spacing, chart size, colors, typography, or component arrangement may be refined in a later phase without changing the core functionality.