<div align="center">

# 🩸 BloodLink

### Blood Donor & Request Management System

**A dynamic web application that connects patients who need blood with willing donors in the same district of Bangladesh.**

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/Runs%20on-XAMPP-FB7A24?logo=xampp&logoColor=white)
![Tests](https://img.shields.io/badge/tests-29%20passed-brightgreen)

*Web Engineering course project: CRUD · Login/Register · Database design (ER diagram)*

<img src="docs/screenshots/01_home.png" alt="BloodLink home page" width="900">

</div>

> ### 👨‍🏫 For the examiner: quick login
> **Only XAMPP is needed.** Nothing else to install. 📘 **[Step-by-step setup & login guide (with troubleshooting)](docs/SETUP_GUIDE.md)**
>
> 1. Install [XAMPP](https://www.apachefriends.org/download.html), start **Apache** and **MySQL**, copy this folder to `C:\xampp\htdocs\bloodlink`.
> 2. Open **http://localhost/phpmyadmin** → **Import** → `database/schema.sql` → **Import**.
> 3. Open **http://localhost/bloodlink/** → **Login**.
> 4. Use one of these accounts:
>
> | Email | Password | Role in the demo |
> |---|---|---|
> | **`rahim@example.com`** | **`password123`** | Owns a request with a responder: try **Edit / Delete** and see responder phones |
> | **`karima@example.com`** | **`password123`** | Another user: try **"I can donate"**. Editing Rahim's request is blocked |
>
> Every account in [Demo accounts](#-demo-accounts) uses the same password.

---

## 📑 Table of contents

1. [The problem](#-the-problem)
2. [Our solution](#-our-solution)
3. [Features](#-features)
4. [Course requirements checklist](#-course-requirements-checklist)
5. [Screenshots](#-screenshots)
6. [Database design (ER diagram)](#-database-design-er-diagram)
7. [How the system works](#-how-the-system-works)
8. [Tech stack](#-tech-stack)
9. [Project structure](#-project-structure)
10. [Installation (XAMPP)](#-installation-xampp)
11. [Demo accounts](#-demo-accounts)
12. [Security](#-security)
13. [Testing](#-testing)
14. [Future improvements](#-future-improvements)
15. [বাংলায় সংক্ষেপে](#-বাংলায়-সংক্ষেপে)
16. [Author](#-author)

---

## ❗ The problem

When a patient needs blood urgently, the family usually posts on Facebook and phones dozens of people. There is no simple place to answer three questions quickly:

- **Who** has the right blood group?
- Are they **nearby**, in the same district?
- Are they **eligible to donate now**, with at least 90 days since their last donation?

## ✅ Our solution

**BloodLink** brings patients and donors together on one website:

| Step | What happens |
|:---:|---|
| 1️⃣ | A patient's family **posts a blood request**: blood group, bags, hospital, district and date. |
| 2️⃣ | Donors see **matching requests** on their dashboard, or search all open requests. |
| 3️⃣ | A donor presses **"I can donate"** and can add a short message. |
| 4️⃣ | The requester sees every responder **with a phone number**, calls them, and marks the request **Fulfilled**. |

---

## ✨ Features

| | Feature | Details |
|---|---|---|
| 🔐 | **Register / Login / Logout** | Validation, unique email, hashed passwords, secure sessions |
| 📝 | **Blood requests (full CRUD)** | Create, view, edit (including status Open / Fulfilled / Closed), delete |
| 🔎 | **Search & filters** | By blood group, district, status and patient/hospital name, with pagination |
| 🩸 | **Donor responses** | "I can donate" with a message, and withdraw the offer later |
| 🧑‍🤝‍🧑 | **Find donors** | Search by group and district, filter "eligible now" (90-day rule) |
| 📊 | **Dashboard** | My requests, responses received, my offers, and requests that match my blood group and district |
| 👤 | **Profile** | Update info and last donation date, change password, delete account |
| 🔒 | **Privacy** | Phone numbers are visible only to logged-in users; responder phones only to the request owner |
| 📱 | **Responsive design** | Works on mobile, tablet and desktop, with a mobile menu |
| 🗺️ | **All 64 districts** | District list covers the whole of Bangladesh |

---

## 📋 Course requirements checklist

| Requirement | Status | Where to find it |
|---|:---:|---|
| Dynamic website for a real problem | ✅ | Blood donor matching for Bangladesh |
| HTML, CSS, JavaScript | ✅ | `*.php` views, `assets/css/style.css`, `assets/js/app.js` |
| Back end (PHP) + database (MySQL) | ✅ | `includes/db.php` (PDO), `database/schema.sql` |
| **C**reate | ✅ | `request_form.php` (new request), `actions/respond.php` (offer), `register.php` (user) |
| **R**ead | ✅ | `requests.php`, `request_view.php`, `donors.php`, `dashboard.php` |
| **U**pdate | ✅ | `request_form.php?id=…` (edit request and status), `profile.php` (profile and password) |
| **D**elete | ✅ | `actions/request_delete.php`, `actions/respond.php` (withdraw), `profile.php` (delete account) |
| Login / Register system | ✅ | `register.php`, `login.php`, `actions/logout.php` |
| Database design / ER diagram | ✅ | [`docs/ER_Diagram.png`](docs/ER_Diagram.png), [`docs/ER_Diagram.md`](docs/ER_Diagram.md) |

---

## 📸 Screenshots

### Public pages

| Home | All requests | Filtered requests |
|:---:|:---:|:---:|
| <img src="docs/screenshots/01_home.png" width="300"> | <img src="docs/screenshots/02_requests_list.png" width="300"> | <img src="docs/screenshots/03_requests_filtered.png" width="300"> |
| Landing page, quick search, live stats | Every request with status and responders | Filter by O+ and Bogura |

### Login & Register

| Register | Validation errors | Login |
|:---:|:---:|:---:|
| <img src="docs/screenshots/06_register.png" width="300"> | <img src="docs/screenshots/05_register_validation.png" width="300"> | <img src="docs/screenshots/07_login.png" width="300"> |
| Choose blood group and district | Server-side checks on every field | Demo account shown |

### CRUD: blood requests

| Create | Read (owner view) | Update |
|:---:|:---:|:---:|
| <img src="docs/screenshots/10_create_request.png" width="300"> | <img src="docs/screenshots/09_request_owner_view.png" width="300"> | <img src="docs/screenshots/11_edit_request.png" width="300"> |
| Post a new request | Owner sees responders' phones, Edit / Delete | Edit details and change status |

### Donors, dashboard & profile

| Dashboard | Donor view of a request | Find donors |
|:---:|:---:|:---:|
| <img src="docs/screenshots/08_dashboard.png" width="300"> | <img src="docs/screenshots/14_request_donor_view.png" width="300"> | <img src="docs/screenshots/12_find_donors_logged_in.png" width="300"> |
| My requests, my offers, matches | "I can donate" with a message | Eligibility by the 90-day rule |

| Profile | Mobile home | Mobile menu |
|:---:|:---:|:---:|
| <img src="docs/screenshots/13_profile.png" width="300"> | <img src="docs/screenshots/15_mobile_home.png" width="180"> | <img src="docs/screenshots/16_mobile_menu.png" width="180"> |
| Update, change password, delete account | Responsive layout | Collapsible navigation |

---

## 🗄️ Database design (ER diagram)

<div align="center"><img src="docs/ER_Diagram.png" alt="ER Diagram" width="900"></div>

The database has **three tables**:

| Table | What it stores | Keys |
|---|---|---|
| `users` | Every registered person. `is_donor` decides who appears in donor search | `id` **PK**, `email` **UNIQUE** |
| `blood_requests` | A request for blood posted by a user | `id` **PK**, `user_id` **FK** → `users.id` |
| `responses` | A donor's offer to donate for a request | `id` **PK**, `request_id` **FK** → `blood_requests.id`, `donor_id` **FK** → `users.id`, **UNIQUE** (`request_id`, `donor_id`) |

**Relationships**

- `users` **1 : N** `blood_requests`: a user can post many requests.
- `users` **1 : N** `responses`: a donor can respond to many requests.
- `blood_requests` **1 : N** `responses`: a request can receive many responses.
- `responses` turns the **many-to-many** relationship between donors and requests into two one-to-many relationships.
- `ON DELETE CASCADE` keeps the data consistent when a user or a request is deleted.
- The tables are in **3NF**: no repeating groups, no partial or transitive dependencies.

<details>
<summary><b>Editable Mermaid version of the ER diagram</b></summary>

```mermaid
erDiagram
    USERS ||--o{ BLOOD_REQUESTS : posts
    USERS ||--o{ RESPONSES : "gives (as donor)"
    BLOOD_REQUESTS ||--o{ RESPONSES : receives
    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        varchar phone
        enum blood_group
        varchar district
        tinyint is_donor
        date last_donation
        datetime created_at
    }
    BLOOD_REQUESTS {
        int id PK
        int user_id FK
        varchar patient_name
        enum blood_group
        tinyint bags
        varchar hospital
        varchar district
        date needed_date
        varchar contact_phone
        text note
        enum status
        datetime created_at
        datetime updated_at
    }
    RESPONSES {
        int id PK
        int request_id FK
        int donor_id FK
        varchar message
        datetime created_at
    }
```
</details>

---

## 🔄 How the system works

```mermaid
flowchart LR
    V([Visitor]) -->|Register / Login| U[Logged-in user]
    U -->|Create| R[(blood_requests)]
    U -->|Search| D[(users: donors)]
    R -->|Matches group + district| DB[Donor dashboard]
    DB -->|I can donate| X[(responses)]
    X -->|Phone numbers| O[Request owner]
    O -->|Update status: Fulfilled| R
```

**Request life cycle:** `Open` → donors respond → owner calls them → `Fulfilled` (or `Closed`). Closed and fulfilled requests no longer accept responses.

---

## 🛠️ Tech stack

| Layer | Technology | Why |
|---|---|---|
| Front end | HTML5, CSS3, vanilla JavaScript | Lightweight, no framework needed, responsive with CSS Grid/Flexbox |
| Back end | PHP 8 with PDO | Runs on any XAMPP. Prepared statements for safety |
| Database | MySQL / MariaDB | Relational data with foreign keys and constraints |
| Server | Apache (XAMPP) or `php -S` | Easy to run on any Windows PC |

---

## 📁 Project structure

```
bloodlink/
├── index.php              🏠 Home: hero, quick donor search, live stats, urgent requests
├── register.php           🔐 Create an account
├── login.php              🔐 Log in
├── dashboard.php          📊 My requests, my offers, matching requests
├── requests.php           📋 All requests: search, filters, pagination        (Read)
├── request_view.php       📄 Request details, responders, "I can donate"       (Read)
├── request_form.php       📝 New request / edit request                         (Create, Update)
├── donors.php             🔎 Find donors by group, district and eligibility    (Read)
├── profile.php            👤 Edit profile, change password, delete account     (Update, Delete)
│
├── actions/               ⚙️ Form handlers (POST only, CSRF protected)
│   ├── logout.php
│   ├── request_delete.php                                                        (Delete)
│   └── respond.php        offer to donate / withdraw                            (Create, Delete)
│
├── includes/              🧩 Shared code
│   ├── config.php         database settings
│   ├── db.php             PDO connection (MySQL, or SQLite for a quick demo)
│   ├── functions.php      sessions, auth, CSRF, validation, helpers
│   ├── header.php         page header + navigation
│   └── footer.php
│
├── assets/
│   ├── css/style.css      all styles (responsive)
│   └── js/app.js          menu, delete confirmation, validation, password toggle, auto-filter
│
├── database/
│   └── schema.sql         3 tables + demo data (import in phpMyAdmin)
│
├── docs/
│   ├── ER_Diagram.png     ER diagram (also .svg)
│   ├── ER_Diagram.md      Mermaid source, relationships, normalization
│   ├── SETUP_GUIDE.md     step-by-step install, login, test checklist, troubleshooting
│   └── screenshots/       16 screenshots of the running app
│
├── tests/
│   └── flow_test.py       29 automated end-to-end checks
│
├── README.md
└── LICENSE
```

---

## 🚀 Installation (XAMPP)

> 📘 New to XAMPP? Follow the **[detailed setup & login guide](docs/SETUP_GUIDE.md)**. It has every click, a 5-minute checklist to test each requirement, and a troubleshooting table.

### What to install

| Software | Required | Link |
|---|:---:|---|
| **XAMPP** (Apache + PHP 8 + MySQL + phpMyAdmin, all in one) | ✅ | https://www.apachefriends.org/download.html |
| A web browser | ✅ | Chrome / Edge / Firefox |
| Git | optional | only to `git clone` (or use **Download ZIP**) |
| Python 3 | optional | only to run the automated tests |

No Composer, Node.js or framework is needed.

### Steps

**1. Get the code**

Download this repository as ZIP (**Code → Download ZIP**) and extract it, or:
```bash
git clone https://github.com/feroz-afm/bloodlink-blood-donor-management.git
```

**2. Put it in `htdocs`**

Copy the folder to `C:\xampp\htdocs\` and rename it to **`bloodlink`**.

**3. Start the servers**

Open the **XAMPP Control Panel** and click **Start** for **Apache** and **MySQL**.

**4. Create the database**

1. Open **http://localhost/phpmyadmin**.
2. Click the **Import** tab.
3. Choose `bloodlink/database/schema.sql` and click **Go** (or **Import**).
4. A database called **`bloodlink`** appears, with 3 tables and demo data.

**5. Open the website**

Go to **http://localhost/bloodlink/** 🎉

> **MySQL has a password, or a different port?** Edit `includes/config.php` (`DB_USER`, `DB_PASS`, `DB_PORT`).

<details>
<summary><b>Optional: run without MySQL (SQLite quick demo)</b></summary>

```bash
cd bloodlink
# Linux / macOS
BL_DB_DRIVER=sqlite php -S localhost:8000
# Windows PowerShell
$env:BL_DB_DRIVER="sqlite"; php -S localhost:8000
```
Open http://localhost:8000. The file `database/bloodlink.sqlite` is created automatically with the same demo data.
</details>

---

## 👥 Demo accounts

Password for every demo account: **`password123`**

| Email | Blood group | District | Good for testing |
|---|:---:|---|---|
| `rahim@example.com` | O+ | Bogura | Owner of a request that already has a responder |
| `karima@example.com` | A+ | Dhaka | Responding to other people's requests |
| `nusrat@example.com` | O- | Bogura | A donor with offers on two requests |
| `sajid@example.com` | B+ | Rajshahi | Recently donated, so shown as "not eligible yet" |

Or click **Register** and create your own account.

---

## 🔒 Security

| Threat | Protection |
|---|---|
| SQL injection | Every query uses **PDO prepared statements** |
| XSS | All output is escaped with `htmlspecialchars` (`e()` helper) |
| CSRF | Every POST form has a **random token**, checked with `hash_equals` |
| Password theft | `password_hash` (bcrypt) / `password_verify`. Plain passwords are never stored |
| Session fixation | `session_regenerate_id()` on login and logout; cookies are `HttpOnly` and `SameSite=Lax` |
| Unauthorized edits | Edit and delete check **owner = logged-in user** on the server, not only in the UI |
| Open redirect | Login `next=` only accepts local page names |
| Privacy | Phones hidden from guests. Responder phones are shown only to the request owner |

---

## 🧪 Testing

`tests/flow_test.py` runs **29 end-to-end checks** against the running site:

- Register (including duplicate email and validation), login, wrong password, logout
- Create, list, filter, search, update and delete a request
- Another user **cannot** edit or delete someone else's request
- Offer to donate, duplicate offer blocked, withdraw
- Phone privacy, CSRF rejection (HTTP 419) and HTML escaping
- Profile update, password change, account deletion

```bash
python tests/flow_test.py http://localhost/bloodlink/
# 29 passed, 0 failed
```
> Run it on a fresh database (re-import `schema.sql`), because the test creates and removes its own user and requests.

---

## 🔮 Future improvements

- SMS or email alerts to matching donors when a new request is posted
- An admin panel to verify hospitals and remove fake requests
- A map view of requests and donors (Google Maps / OpenStreetMap)
- A Bangla language option for the whole interface
- Donation history and badges for regular donors

---

## 🇧🇩 বাংলায় সংক্ষেপে

**BloodLink** একটি ডায়নামিক ওয়েবসাইট। জরুরি মুহূর্তে রোগীর পরিবার এখানে রক্তের অনুরোধ দিতে পারে, আর একই জেলার রক্তদাতারা দ্রুত সাড়া দিতে পারেন।

- **লগইন/রেজিস্টার:** নিজের রক্তের গ্রুপ আর জেলা দিয়ে অ্যাকাউন্ট খোলা যায়।
- **CRUD:**
  - রক্তের অনুরোধ **যোগ** করা যায় (Create)।
  - অনুরোধ **দেখা** আর খোঁজা যায় (Read)।
  - অনুরোধ **এডিট** করে স্ট্যাটাস বদলানো যায় (Update)।
  - অনুরোধ **মুছে ফেলা** যায় (Delete)।
- **রক্তদাতা খোঁজা:** গ্রুপ আর জেলা দিয়ে খোঁজা যায়। শেষ রক্তদানের পর ৯০ দিন না হলে "এখনো উপযুক্ত নয়" দেখায়।
- **"I can donate":** রক্তদাতা সাড়া দিলে অনুরোধকারী তাঁর ফোন নম্বর দেখতে পান।
- **ডাটাবেস:** ৩টি টেবিল (`users`, `blood_requests`, `responses`)। ER ডায়াগ্রাম আছে `docs` ফোল্ডারে।
- **চালানোর নিয়ম:**
  1. XAMPP চালু করো।
  2. phpMyAdmin-এ `database/schema.sql` ইমপোর্ট করো।
  3. ব্রাউজারে `localhost/bloodlink` খোলো।
  4. ডেমো লগইন: `rahim@example.com` / `password123`

---

## 👨‍💻 Author

<table>
  <tr>
    <td align="center" width="240">
      <img src="docs/author.jpg" width="160" alt="Md Feroz Ahmed"/><br/>
      <b>Md Feroz Ahmed</b><br/>
      Developer · Designer<br/>
      <a href="https://github.com/feroz-afm">@feroz-afm</a>
    </td>
    <td>
      <b>Role in this project:</b> everything, end to end.
      <ul>
        <li>Problem analysis and feature planning</li>
        <li>Database design, ER diagram and normalization</li>
        <li>Back end in PHP: authentication, CRUD, validation, security</li>
        <li>Front end: responsive UI in HTML, CSS and JavaScript</li>
        <li>Testing (29 automated checks) and documentation</li>
      </ul>
      <b>Course:</b> Web Engineering
    </td>
  </tr>
</table>

---

<div align="center">

**Made with ❤️ for the Web Engineering course by [Md Feroz Ahmed](https://github.com/feroz-afm)**

*Every drop counts.* 🩸

</div>
