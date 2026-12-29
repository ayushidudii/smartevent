# Pravah – Smart Event Hub (SKIT Jaipur)

A PHP & MySQL web application built for **Pravah**, the annual cultural and technical fest of **Swami Keshvanand Institute of Technology (SKIT), Jaipur**. It provides a public event showcase, participant registration with digital QR event passes, and an admin panel for managing and exporting registrations.

---

## Features

### Public Website
- **Home (`index.php`)**: Animated particle hero canvas, event countdown timer, and scroll-triggered animated stat counters.
- **About Event (`about.php`) & About SKIT (`about_college.php`)**: Overview of the fest and the institute.
- **Schedule (`schedule.php`)**: Two-day tabbed schedule (September 19–20, 2026) categorized by Keynote, Technical, Cultural, and Break sessions.
- **Speakers (`speakers.php`)**: Keynote speaker profiles with topics, schedules, bios, and social links.
- **Gallery (`gallery.php`)**: Event photo grid (`gallery/`) with interactive modal lightbox viewer (`Escape` / click outside to close).
- **Contact (`contact.php`)**: Inquiry form stored directly in the MySQL `contacts` table.
- **UI/UX**: Responsive Bootstrap 5 layout, AOS scroll animations, loading spinner, toast notifications, back-to-top button, and a persistent **Dark / Light mode** toggle (`localStorage`).

### Participant Portal
- **Registration (`register.php`)**:
  - Client-side and server-side validation (10-digit Indian mobile number, age 15–60, 8+ char password, matching passwords, terms checkbox).
  - Real-time AJAX duplicate email check (`check_email.php`).
  - Live password strength meter and show/hide password toggles.
  - Optional/supported ID proof upload (`JPG`, `JPEG`, `PNG`, or `PDF`, max **2 MB**) saved to `uploads/`.
  - Passwords hashed with `password_hash(..., PASSWORD_BCRYPT)`.
  - Auto-login after successful registration with rollback on registration insert failure.
- **Login & Logout (`login.php`, `logout.php`)**: Session-based authentication with optional "Remember Me" cookie (30 days) and redirect support.
- **Digital Event Pass & Receipt (`success.php`)**: Unique Registration ID (`PRAVAH-YYYY-XXXX`), QR code generated via `api.qrserver.com`, and print support.
- **User Dashboard (`dashboard.php`)**:
  - Registration overview and status badge (`pending`, `approved`, `rejected`).
  - Printable receipt & event pass tab.
  - Edit profile details (name, phone, college, city, age).
  - Change password (requires current password verification).

### Admin Panel
- **Admin Login & Logout (`admin/login.php`, `admin/logout.php`)**: Dedicated authenticated admin session.
- **Dashboard (`admin/index.php`)**: Summary statistics (total, approved, pending, today's registrations), pending badge counter, recent registrations table, and quick approve/reject/delete actions.
- **Manage Registrations (`admin/registrations.php`)**: Search by name, email, phone, college, or city; filter by event category and status; approve, reject, or delete records.
- **Edit Participant (`admin/edit_participant.php`)**: Update participant profile details, event category, and registration status.
- **CSV Export (`admin/export.php`)**: Download all registrations as a timestamped `.csv` file (`Pravah_Registrations_YYYY-MM-DD_HH-ii.csv`).

---

## Tech Stack

- **Backend**: PHP (MySQLi prepared statements, PHP sessions)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3 (`css/style.css`, `css/admin.css`), Vanilla JavaScript (`js/main.js`)
- **UI & CDN Libraries**:
  - Bootstrap `5.3.2`
  - Font Awesome `6.5.0`
  - AOS (Animate On Scroll) `2.3.1`
  - Google Fonts (`Poppins`, `Inter`)
  - QR code generation via [QR Server API](https://goqr.me/api/)

---

## Project Structure

```text
smartevent/
├── admin/
│   ├── edit_participant.php   # Edit participant details & status
│   ├── export.php             # Export registrations to CSV
│   ├── index.php              # Admin dashboard & quick actions
│   ├── login.php              # Admin authentication
│   ├── logout.php             # Admin session logout
│   └── registrations.php      # Search, filter & manage registrations
├── css/
│   ├── admin.css              # Admin panel styles
│   └── style.css              # Main website styles & dark/light themes
├── database/
│   └── smart_event.sql        # Database schema & default admin seed
├── gallery/                   # Event gallery photos (.jfif)
├── images/                    # Site branding & logos (logo.png, pravah_logo.jpg)
├── includes/
│   ├── admin_footer.php       # Admin footer
│   ├── admin_header.php       # Admin HTML head & assets
│   ├── auth.php               # Session, login guards & remember-me helpers
│   ├── db.php                 # Environment-aware DB config & BASE_URL detection
│   ├── footer.php             # Public site footer & JS scripts
│   ├── functions.php          # Validation, sanitization, flash messages & helpers
│   └── header.php             # Public HTML head, loader, flash toast & navbar
├── js/
│   └── main.js                # Theme toggle, countdown, lightbox, validation & AJAX
├── photos/                    # Speaker portrait photos (.jfif)
├── uploads/                   # Uploaded participant ID proofs (+ index.html)
├── about.php                  # About Pravah page
├── about_college.php          # About SKIT Jaipur page
├── check_email.php            # JSON endpoint for live duplicate email check
├── contact.php                # Contact form & venue details
├── dashboard.php              # Participant dashboard
├── debug_register.php         # Temporary diagnostic script (delete before deploy)
├── gallery.php                # Photo gallery with lightbox
├── index.php                  # Landing page
├── login.php                  # Participant login
├── logout.php                 # Participant logout
├── register.php               # Participant registration form
├── reset_admin.php            # One-time admin password reset script (delete after use)
├── schedule.php               # Two-day event schedule
├── speakers.php               # Keynote speakers page
└── success.php                # Official event pass & QR ticket
```

---

## Database Schema

Defined in [`database/smart_event.sql`](database/smart_event.sql):

| Table | Purpose | Key Columns |
| :--- | :--- | :--- |
| `users` | Participant accounts | `id`, `fullname`, `email` (unique), `phone`, `gender`, `age`, `college`, `city`, `password`, `created_at` |
| `registrations` | Event registrations linked to users (`ON DELETE CASCADE`) | `id`, `user_id` (FK), `event_type`, `id_proof`, `status` (`pending`/`approved`/`rejected`), `registration_date` |
| `admin` | Admin panel accounts | `id`, `username` (unique), `password` |
| `contacts` | Messages submitted from `contact.php` | `id`, `name`, `email`, `subject`, `message`, `submitted_at` |

### Supported Event Categories
Defined in `getEventTypes()` in [`includes/functions.php`](includes/functions.php):
- Technical Workshop
- Cultural Performance
- Sports Event
- Seminar / Talk
- Hackathon
- Quiz Competition
- Art & Photography
- Dance & Music

---

## Local Setup (XAMPP)

1. **Place the project folder** inside your XAMPP `htdocs` directory:
   ```text
   C:\xampp\htdocs\smartevent
   ```
2. **Start Apache and MySQL** from the XAMPP Control Panel.
3. **Create the database and import the schema**:
   - Open `http://localhost/phpmyadmin`.
   - Create a new database named `smart_event`.
   - Select `smart_event`, open the **Import** tab, and import `database/smart_event.sql`.
4. **Verify upload permissions**:
   - Make sure the `uploads/` folder exists and is writable by the web server.
5. **Open the application**:
   - **Public Website**: `http://localhost/smartevent/`
   - **Admin Panel**: `http://localhost/smartevent/admin/login.php`

### Default Admin Credentials
- **Username**: `admin`
- **Password**: `Admin@123`

> **Note**: If the seeded password hash in `database/smart_event.sql` does not match `Admin@123` on your setup, visit `http://localhost/smartevent/reset_admin.php` once to reset the `admin` account to `Admin@123`, and then **delete `reset_admin.php` immediately**.

---

## Environment Configuration

[`includes/db.php`](includes/db.php) automatically handles:
- **`BASE_URL` detection**: Calculates the project subfolder dynamically relative to the web root (works whether hosted at `/` or `/smartevent/`).
- **Environment switching**: Uses local XAMPP defaults (`localhost`, `root`, empty password, `smart_event`) when accessed via `localhost`, `127.0.0.1`, or `::1`, and switches to the production configuration block for remote hosts (e.g., InfinityFree).

---

## Security & Pre-Deployment Checklist

Before deploying this project to a live server or pushing it to a public repository:

- [ ] **Delete temporary utility scripts**: Remove `reset_admin.php` and `debug_register.php`.
- [ ] **Rotate admin credentials**: Change the default `admin` / `Admin@123` password immediately, and remove the default-credential hint displayed in `admin/login.php`.
- [ ] **Secure database credentials**: Avoid committing real production credentials in `includes/db.php` — move them to environment variables or an untracked config file, and rotate any credentials that were previously committed.
- [ ] **Disable PHP error display in production**: Remove or turn off `ini_set('display_errors', 1)` in `register.php` (and avoid echoing raw `$conn->error` messages to users).
- [ ] **Verify `uploads/` security**: Keep `uploads/index.html` (or disable directory listing) and consider restricting script execution inside `uploads/` via `.htaccess`.
- [ ] **Harden cookies / CSRF**: Consider replacing the raw user ID `remember_user` cookie with a random server-side token and adding CSRF tokens to state-changing forms/actions.
# smartevent
# smartevent
