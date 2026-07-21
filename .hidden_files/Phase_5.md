# Phase 5 – Exercise Sharing

## Objective

Implement an internal exercise sharing feature that allows users to share individual exercise records with other registered users.

This is an internal community feature only.

Users can choose exactly which exercise record they want to share.

Sharing is **record-based**, NOT exercise-type-based.

Example:

- Running (22 Jul 2026) → Shared
- Running (25 Jul 2026) → Not Shared
- Running (28 Jul 2026) → Not Shared

Even if multiple records have the same exercise type, each record is completely independent.

---

# Scope

This phase ONLY includes:

- Share page
- Bootstrap Tabs
- My Activities
- Community Feed
- Share
- Unshare
- Shared status
- Database update

Do NOT implement:

- Likes
- Comments
- Notifications
- Exercise Edit
- Exercise Delete
- Admin Panel
- Dashboard Statistics
- Weekly Progress Chart
- Search
- Filter
- Export
- Responsive Polish

---

# 5.1 Database

Modify the exercises table.

Add ONE new column:

```sql
is_shared BOOLEAN NOT NULL DEFAULT FALSE
```

Meaning:

- 0 = Private
- 1 = Shared

Every exercise record stores its own sharing status.

Sharing one record must NEVER affect any other record.

---

# 5.2 Navigation

Use the existing navigation bar.

Keep the existing:

Share

menu.

Do NOT create additional navigation items.

Clicking Share opens:

Share Page

---

# 5.3 Share Page

Create a new Share page.

Use Bootstrap Tabs.

There will be TWO tabs.

## Tab 1

My Activities

## Tab 2

Community

Default tab:

My Activities

---

# 5.4 My Activities

Display ONLY the logged-in user's exercise records.

Sort records using:

Newest First

```sql
ORDER BY exercise_date DESC, id DESC
```

Use Bootstrap Cards.

Each card displays:

- Exercise Type
- Exercise Date
- Duration
- Distance
- Calories

Example:

```text
🏃 Running

22 Jul 2026

57 mins
5 km
320 kcal

[ Share ]
```

Every card represents ONE exercise record.

Each record can be shared independently.

---

# 5.5 Share

If a record is NOT shared:

Display:

```text
[ Share ]
```

When clicked:

Immediately:

- Update is_shared = 1
- Refresh UI immediately

No:

- Confirmation modal
- Popup
- Extra page

---

# 5.6 Shared Status

If a record is already shared:

Display:

```text
✓ Shared

[ Unshare ]
```

The Shared label should be clearly visible.

---

# 5.7 Unshare

Clicking:

Unshare

Immediately:

- Update is_shared = 0
- Remove the record from Community immediately
- Refresh UI

No confirmation modal.

---

# 5.8 Community

Display ALL shared exercise records.

From ALL registered users.

Sort records:

Newest First.

```sql
ORDER BY id DESC
```

Use Bootstrap Cards.

Each card displays ONLY:

- User Full Name
- Exercise Type
- Exercise Date
- Duration
- Distance
- Calories

Example:

```text
👤 Lim Zhi Hui

🏃 Running

22 Jul 2026

57 mins

5 km

320 kcal
```

Do NOT display:

- Email
- Password
- User ID
- Start Time
- End Time
- Created At
- Updated At

Community is read-only.

---

# 5.9 Empty State

If nobody has shared any exercise:

Display:

```text
No shared activities yet.

Be the first to share your exercise with the community!
```

Do NOT leave the page empty.

---

# 5.10 Security

Users can ONLY:

- Share their own exercise records.
- Unshare their own exercise records.

Users must NEVER:

- Share another user's records.
- Unshare another user's records.
- Modify Community records.

Always verify ownership using the logged-in user's ID.

---

# Deliverables

## Create

- ShareController.php
- Share page

## Modify

- Exercise Model
- Database schema
- Routes
- Navigation
- Bootstrap Tabs
- Bootstrap Cards

---

# UI Requirements

Use the existing project design.

Keep the same:

- Bootstrap theme
- Card design
- Colours
- Typography
- Button styles
- Responsive layout

The Share page should feel like part of the existing application.

---

# Out of Scope

The following features are NOT included in this phase:

- Dashboard Statistics
- Weekly Progress Chart
- Admin Panel
- Exercise Edit
- Exercise Delete
- Likes
- Comments
- Notifications
- Search
- Filter
- Export
- Responsive Improvements
- Final UI Polish

These features will be implemented in future phases if required.