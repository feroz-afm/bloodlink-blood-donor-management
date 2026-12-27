# 🩸 BloodLink — Blood Donor & Request Management System

A dynamic web application that connects patients who need blood with willing donors in the same district of Bangladesh.
Built for the **Web Engineering** course project.

## The problem

When a patient needs blood urgently, families usually post on Facebook and phone dozens of people.
There is no simple place to see **who has the right blood group nearby and is eligible to donate now**.
BloodLink solves this:

- A patient's family **posts a blood request** (group, bags, hospital, district, date).
- Donors **search open requests** or get **matching requests on their dashboard**, and press **"I can donate"**.
- The requester sees every responder **with a phone number** and marks the request as fulfilled.
- Anyone can **search donors** by blood group and district; donors who gave blood in the last 90 days are shown as "not eligible yet".

## Tech stack

| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3 (responsive, no framework), vanilla JavaScript |
| Back end | PHP 8 (plain PHP with PDO) |
| Database | MySQL / MariaDB (XAMPP). SQLite also works for a quick demo |
| Server | Apache (XAMPP) or PHP's built-in server |

## Features checklist

| Requirement | Where it is |
|---|---|
| **Register** | `register.php`: validation, unique email, password hashing (`password_hash`) |
| **Login / Logout** | `login.php`, `logout.php`: `password_verify`, session ID regenerated on login |
| **Create** | `request_form.php`: post a new blood request · `respond.php`: offer to donate |
| **Read** | `requests.php` (list, search, filter, pagination), `request_view.php` (details), `donors.php` (donor search), `dashboard.php` |
| **Update** | `request_form.php?id=…`: edit a request and change its status · `profile.php`: edit profile, change password |
| **Delete** | `request_delete.php`: delete own request · `respond.php`: withdraw offer · `profile.php`: delete account |
| **Database design / ER diagram** | `docs/ER_Diagram.png` (+ `.svg`, `docs/ER_Diagram.md`) and `database/schema.sql` |

### Security

- All SQL uses **prepared statements** (no SQL injection).
- All output is escaped with `htmlspecialchars` (no XSS).
- Every form has a **CSRF token**.
- Only the owner can edit or delete a request. This is checked on the server, not only hidden in the UI.
- Responder phone numbers are visible **only to the request owner**. Donor phones are visible only to logged-in users.

## How to run (XAMPP)

1. Install **XAMPP** and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `bloodlink` folder into `C:\xampp\htdocs\`.
3. Open **http://localhost/phpmyadmin**. Choose **Import**, select `database/schema.sql`, and click **Go**.
   This creates the `bloodlink` database with 3 tables and demo data.
4. Open **http://localhost/bloodlink/** in the browser.
5. Log in with a demo account (password for all: `password123`):
   - `rahim@example.com` (O+, Bogura)
   - `karima@example.com` (A+, Dhaka)
   - `nusrat@example.com` (O-, Bogura)

If your MySQL has a password, or you use another port, edit `includes/config.php`.

### Quick demo without MySQL (optional)

```bash
cd bloodlink
BL_DB_DRIVER=sqlite php -S localhost:8000      # Windows PowerShell: $env:BL_DB_DRIVER="sqlite"; php -S localhost:8000
```
Open http://localhost:8000. The SQLite file `database/bloodlink.sqlite` is created automatically with the same demo data.

## Database design

![ER Diagram](docs/ER_Diagram.png)

| Table | Purpose | Key columns |
|---|---|---|
| `users` | Every registered person; `is_donor` decides if they appear in donor search | `id` PK, `email` UNIQUE |
| `blood_requests` | A request for blood posted by a user | `id` PK, `user_id` FK → `users.id` |
| `responses` | A donor offering to donate for a request (resolves the many-to-many between donors and requests) | `id` PK, `request_id` FK → `blood_requests.id`, `donor_id` FK → `users.id`, UNIQUE(`request_id`,`donor_id`) |

Relationships:
- **users 1 : N blood_requests**: one user can post many requests.
- **users 1 : N responses**: one donor can respond to many requests.
- **blood_requests 1 : N responses**: one request can receive many responses.
- `ON DELETE CASCADE` keeps the data consistent when a user or request is deleted.

## Project structure

```
bloodlink/
├── index.php            Home: hero, quick donor search, stats, urgent requests
├── register.php         Create account
├── login.php            Log in
├── logout.php           Log out (POST + CSRF)
├── dashboard.php        My requests, my offers, matching requests
├── requests.php         All requests: search, filter, pagination
├── request_view.php     Request details + responders + "I can donate"
├── request_form.php     Create / edit a request
├── request_delete.php   Delete a request
├── respond.php          Offer to donate / withdraw offer
├── donors.php           Search donors by group, district, eligibility
├── profile.php          Update profile, change password, delete account
├── includes/            config, PDO connection, helpers, header, footer
├── assets/css/style.css
├── assets/js/app.js     Menu, delete confirmations, validation, password toggle, auto-filter
├── database/schema.sql  Tables + demo data
└── docs/                ER diagram and screenshots
```

## Screenshots

| Home | Requests | Dashboard |
|---|---|---|
| ![](docs/screenshots/01_home.png) | ![](docs/screenshots/02_requests.png) | ![](docs/screenshots/05_dashboard.png) |

More in `docs/screenshots/`.

## Testing

Every flow was tested end to end with **29 automated checks**:
- register, duplicate email, validation, login, wrong password, logout
- create, list, filter, search, update and delete a request
- only the owner can edit or delete
- offer, duplicate offer and withdraw
- phone privacy
- CSRF rejection and HTML escaping
- profile update, password change and account deletion
