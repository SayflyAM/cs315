# Task: Hall Reservation System — CS315 Project

**Tech:** PHP (PDO), MySQL, HTML, CSS (beginner level, minimal code, no JavaScript)  
**DB name:** `mosque_turkey`  
**Roles:** admin (priv=1), user (priv=2)

---

## Database Tables

### `user_info`
| Column   | Type              | Note                |
|----------|-------------------|---------------------|
| u_no     | INT, PK, AUTO_INC |                     |
| u_name   | VARCHAR(50)       | username            |
| Password | VARCHAR(255)      |                     |
| Priv     | INT               | 1=admin, 2=user     |
| Name     | VARCHAR(100)      | full name           |
| Address  | VARCHAR(200)      |                     |
| Telphone | VARCHAR(20)       |                     |
| email    | VARCHAR(100)      |                     |

### `mosque_info`
| Column      | Type              | Note        |
|-------------|-------------------|-------------|
| no          | INT, PK, AUTO_INC |             |
| description | TEXT              | hall details |
| price       | DECIMAL(10,2)     |             |

### `resv_Info`
| Column | Type              | Note                      |
|--------|-------------------|---------------------------|
| r_no   | INT, PK, AUTO_INC |                           |
| u_no   | INT, FK→user_info |                           |
| Paid   | DECIMAL(10,2)     |                           |
| r_date | DATE              |                           |
| Type   | INT               | 0=pending, 1=confirmed    |
| no     | INT, FK→mosque_info |                         |

### `Picture`
| Column   | Type              | Note              |
|----------|-------------------|--------------------|
| pic_no   | INT, PK, AUTO_INC |                   |
| Pic_path | VARCHAR(255)      | image file path    |
| no       | INT, FK→mosque_info |                  |

### Sample Data
- Insert 1 admin: `u_name='admin', Password='admin123', Priv=1`
- Insert 1 user: `u_name='user1', Password='user123', Priv=2`
- Insert 1-2 halls with price

---

## File Structure

```
project/
├── db.php                  ← DB connection (PDO)
├── functions.php           ← all shared functions
├── index.php               ← home page
├── login.php               ← login form + processing
├── logout.php              ← destroy session
├── register.php            ← new user registration
├── admin_dashboard.php     ← admin panel
├── user_dashboard.php      ← user panel
├── halls.php               ← list halls
├── hall_add.php            ← add hall (admin)
├── hall_edit.php           ← edit hall (admin)
├── hall_delete.php         ← delete hall (admin)
├── reservation_add.php     ← add pending reservation (user)
├── reservation_confirm.php ← confirm reservation (admin)
├── reservation_cancel.php  ← cancel reservation (admin)
├── calendar.php            ← monthly calendar view
├── css/style.css           ← single CSS file
├── images/                 ← hall images
└── database/mosque_turkey.sql ← DB export
```

---

## Functions (in `functions.php`)

| Function                  | Purpose                              |
|---------------------------|--------------------------------------|
| `connectDB()`             | return PDO connection                |
| `loginUser($u,$p)`        | check credentials, return user row   |
| `isAdmin()`               | check session priv==1                |
| `isUser()`                | check session priv==2                |
| `addHall($desc,$price)`   | INSERT into mosque_info              |
| `updateHall($no,$d,$p)`   | UPDATE mosque_info                   |
| `deleteHall($no)`         | DELETE from mosque_info              |
| `isDateAvailable($date,$hall)` | check if date+hall not booked   |
| `addReservation($u,$date,$hall,$paid)` | INSERT resv_Info Type=0  |
| `confirmReservation($r_no)` | UPDATE Type=0→1                    |
| `cancelReservation($r_no)` | DELETE from resv_Info               |
| `getReservationsByMonth($m,$y,$hall)` | SELECT for calendar       |
| `validateInput($val,$type)` | PHP server-side validation         |

---

## Build Tasks (in order)

### Task 1 — DB + Connection
- Create `mosque_turkey` database and all 4 tables
- Create `db.php` with `connectDB()` using PDO + prepared statements
- Insert sample admin + user + hall data
- Export as `database/mosque_turkey.sql`

### Task 2 — Login / Logout / Sessions
- `login.php`: form with username + password, validate, start session
- Store `u_no`, `u_name`, `Priv` in `$_SESSION`
- Redirect admin→`admin_dashboard.php`, user→`user_dashboard.php`
- `logout.php`: destroy session, redirect to login
- Block admin pages if `Priv != 1` (redirect to login)

### Task 3 — Hall Management (admin only)
- `halls.php`: list all halls in a table
- `hall_add.php`: form to add hall (description + price), validate, INSERT
- `hall_edit.php?no=X`: form prefilled, UPDATE on submit
- `hall_delete.php?no=X`: delete with confirmation
- Show success/error messages after each action

### Task 4 — Reservations
- `reservation_add.php`: user picks hall + date, check `isDateAvailable()`, INSERT with Type=0
- Block past dates and already-booked dates
- Show clear error if date taken
- `reservation_confirm.php` (admin): list pending (Type=0), button to set Type=1
- `reservation_cancel.php` (admin): filter by month + type, delete selected

### Task 5 — Calendar View
- `calendar.php`: show months from current month to Dec of current year
- Each month = HTML table (7 columns: Sat–Fri or Sun–Sat)
- Color confirmed bookings **green**, pending bookings **orange**
- Show hall number inside booked day cell
- User can click empty day → go to `reservation_add.php?date=YYYY-MM-DD&hall=X`
- Booked days are not clickable

### Task 6 — Validation (PHP only)
- `functions.php` → `validateInput()`: check required fields not empty, email format, phone digits only, price is number
- All validation done server-side in PHP — no JavaScript
- Show red error messages near each field after form submit

### Task 7 — CSS Styling
- Simple clean layout: centered container, basic nav bar
- Table styling with borders
- Form styling with labels above inputs
- Calendar colors: green=confirmed, orange=pending, white=free
- Responsive not required — keep it simple

### Task 8 — Final
- Add comments in every PHP file (Arabic or English)
- Put student name + ID in footer or header of every page
- Export DB → `database/mosque_turkey.sql`
- Test all features once

---

## Rules for AI

1. **Use PDO with prepared statements** — no mysqli, use `$pdo->prepare()` and `execute()` for all queries
2. **Use functions** — all DB operations and validation must go through functions in `functions.php`
3. **No JavaScript at all** — zero JS files, all validation and logic is PHP server-side only
4. **Keep code beginner-level** — no frameworks, no OOP classes, no Composer
5. **Minimal files** — combine where possible, don't over-engineer
6. **Short code** — avoid unnecessary abstraction, write direct PHP
7. **Arabic UI** — all labels, buttons, messages in Arabic. Use `dir="rtl"` and `lang="ar"` on `<html>`
8. **No fancy design** — plain HTML tables, basic forms, simple CSS
9. **Use `<?php ... ?>` mixed with HTML** — standard beginner style
10. **One CSS file only** — no JS files at all
11. **Password stored plain text** — this is a student project (no hashing required)
12. **Full page reload for every action** — no AJAX
13. **Comments in code** — short comments explaining each block
