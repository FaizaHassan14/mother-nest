# Mother Nest — PHP + MySQL version

A Maternal Health Appointment Management System for antenatal care (ANC) in Kenya.
This is the PHP version of the Mother Nest site. The pages are now `.php`,
they talk to the real MySQL database, and nothing is stored in the browser
any more. The look is the same as the HTML version.

**What it does:** expectant mothers book and track ANC visits, write notes to
their doctor, and raise emergency / pain alerts. Doctors see missed visits,
mother notes and alerts, and write a note after every visit. Admins see
everyone's progress at a glance.

## Who built what

- **Faiza Hassan Aden** — mother side: register, login, mother dashboard (booking, notes, emergency alert), videos page
- **Samra Hussein** — staff side: doctor dashboard, staff dashboard, admin dashboard, database

## What changed vs the HTML version

- Every page is now `.php` and reads/writes the MySQL database (`mother_nest`).
- Login and register now use real passwords: `password_hash()` when you register,
  `password_verify()` when you log in. The demo passwords in `database/seed.sql`
  are real bcrypt hashes, not placeholders.
- No more `localStorage` / `js/data.js`. Appointments, notes and alerts are
  shared — a note a mother sends really shows on the doctor's dashboard.
- Missed visits are worked out by the server: a visit still `scheduled` after
  its date has passed is marked `missed`, so `v_missed_visits` fills itself.
- Videos now come from the `educational_videos` table, not from the page.
- Every database query is a prepared statement. There is no `->query()` anywhere.
- The contact form is still a demo — it checks the fields but has no table yet,
  so messages are not saved.
- SMS is still simulated, not sent. Emergency alerts are saved in
  `mother_notes` (with `is_emergency = 1`) and shown in red on the doctor and
  admin dashboards. `sms_logs` is ready for live SMS later.

## Run it on XAMPP (Windows) — 5 steps

1. **Copy this folder** into XAMPP's web folder:
   `C:\xampp\htdocs\mother-nest-php`
   (so the files sit at `C:\xampp\htdocs\mother-nest-php\index.php`).
2. **Open the XAMPP Control Panel** and start **Apache** and **MySQL**.
3. **Import the database** — open http://localhost/phpmyadmin, click the
   **mother_nest** database if it is already there and drop it first
   (Operations → Drop the database), then click **Import** (top menu) →
   **Choose File** → pick `database/schema.sql` → **Import**. Then import
   `database/seed.sql` the same way. You should see a database called
   `mother_nest` with tables `facilities`, `users`, `mother_profiles`,
   `appointments`, `mother_notes`, `doctor_notes`, `educational_videos`,
   `sms_logs`, and the views `v_missed_visits` and `v_unread_emergency_notes`.
4. **Open the site:** http://localhost/mother-nest-php/index.php
5. **Log in** with a demo account below and try it: book a visit as the
   mother, send a note and an emergency alert, then log in as the doctor
   and write a note after the visit.

> No fix was needed to the schema for MariaDB/XAMPP — there are no CHECK
> clauses in it, so it imports as it is. The only change from the old
> `sql/mother_nest_schema.sql` is that the demo password hashes are now real
> bcrypt hashes, and the seed data lives in its own file (`database/seed.sql`).

## Demo logins (testing only — change after the demo)

Log in at **Log in** — pick the role tab first, then enter the details.
Both fields are compulsory (marked with a red `*`).

| Role | Phone / login | Password |
| --- | --- | --- |
| Mother | `0712345678` | `pass123` |
| Doctor | `0722000001` | `staff123` |
| Admin | `0700000000` | `admin123` |

Try this, in order:
1. **Mother (Jane Wanjiku)** — book a visit, write a note to your doctor, tick
   **"This is an emergency / I am in pain"** and send it. See your pregnancy
   progress and the doctor's note from her last visit.
2. **Doctor (Dr. Amina Hassan)** — the mother's note and the emergency alert
   are at the top of the dashboard (red for emergencies). Mark one as read,
   then write a doctor note after a visit — the visit is marked **attended**.
3. **Admin** — see totals, each mother's progress (due date, attended /
   scheduled / missed visits, open emergencies), facilities and all users.
4. **Staff** — log in as the doctor or admin and open
   `staff.php` for the facility missed-visits list.

## Register — only the important fields (Data Protection Act)

Under Kenya's **Data Protection Act, 2019** (data minimisation), registration
only asks for what is needed to create the account. Compulsory (red `*`):

- **Full name** `*`
- **Phone number** `*`
- **Password** `*` (8+ characters, with a letter and a number)

Optional, never required at registration:

- **Expected date of delivery** — helps scheduling, but you can add it later.
- **SMS reminders** — this is consent, not a requirement. It is **unticked**
  by default (opt-in); tick it only if you want reminders.

We do **not** ask for email, address, ID number, blood group or emergency
contact at registration.

## Files

```
index.php             Home page (photo hero, roles, stats)
about.php             About Mother Nest + photo
how-it-works.php      How it works for each role + photo
videos.php            Preparation videos, read from the database
contact.php           Contact form (checked on the server, demo only)
login.php             Login — Mother / Doctor / Admin tabs, both fields *
register.php          Register — only name, phone, password compulsory
mother.php            Mother dashboard: book, cancel, notes, emergency alert, progress
doctor.php            Doctor dashboard: notes, alerts, missed visits, visit notes
staff.php             Staff dashboard: missed visits for one facility
admin.php             Admin dashboard: stats, mothers' progress, users
logout.php            Logs the user out
includes/db.php       One MySQL connection (mother_nest) + safe-print helpers
includes/auth.php     Sessions, login check, require_role()
includes/header.php   Shared header + menu (each page sets $page_title first)
includes/footer.php   Shared footer
css/style.css         Warm rose / teal theme, .req red asterisk, photo styles
js/main.js            Phone menu button only
images/               Local photos (the site works offline)
database/schema.sql   MySQL schema: 8 tables + 2 views (import first)
database/seed.sql     Demo data: 3 facilities, 3 users, videos, visits, notes
```

## Honest notes

- This was **not run live** in the build — there is no PHP or MySQL in the
  machine it was built on, so `php -l` and a live import could not be tested.
  The code was checked by counting and matching instead (see below). Test it
  on XAMPP before the panel, in the order in step 5 above.
- If login says "Wrong details", check the role tab first, then that
  `database/seed.sql` was imported after `schema.sql`.
- If a page says the database is not running, start MySQL in XAMPP.
