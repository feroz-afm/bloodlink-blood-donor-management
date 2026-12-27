# 🛠️ BloodLink: Step-by-step setup & login guide

This guide is for anyone who wants to run and check the project, even with no PHP experience.
It takes about **10 minutes**: most of it is installing XAMPP the first time.

> **বাংলায় দ্রুত ধাপ:** XAMPP ইনস্টল করো → Apache আর MySQL চালু করো → `bloodlink` ফোল্ডারটি `C:\xampp\htdocs\`-এ রাখো → phpMyAdmin-এ `database/schema.sql` ইমপোর্ট করো → ব্রাউজারে `http://localhost/bloodlink/` খোলো → `rahim@example.com` / `password123` দিয়ে লগইন করো।

---

## 1. What you need to install

| # | Software | Needed? | Where to get it | Notes |
|:-:|---|:-:|---|---|
| 1 | **XAMPP** (Apache + PHP + MySQL + phpMyAdmin) | ✅ Yes | https://www.apachefriends.org/download.html | Any version with **PHP 8.0 or newer**. One installer gives everything. |
| 2 | **A web browser** (Chrome, Edge, Firefox) | ✅ Yes | already on your PC | |
| 3 | Git | ❌ Optional | https://git-scm.com | Only if you want to `git clone`. You can download the ZIP instead. |
| 4 | Python 3 | ❌ Optional | https://www.python.org | Only to run the automated tests in `tests/`. |

> Nothing else is needed: no Composer, no Node.js, no framework, no internet connection after installation.

---

## 2. Install XAMPP (first time only)

1. Download **XAMPP for Windows** from the link above and run the installer.
2. Keep the default components selected. **Apache**, **MySQL**, **PHP** and **phpMyAdmin** are required.
3. Install to the default folder **`C:\xampp`**.
4. When Windows Firewall asks, click **Allow access**.
5. At the end, tick **"Start the Control Panel"** and click **Finish**.

---

## 3. Start the servers

1. Open the **XAMPP Control Panel** (Start menu → XAMPP Control Panel).
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.
4. Both names should turn **green**.

> If Apache does not start, see [Troubleshooting](#7-troubleshooting).

---

## 4. Copy the project

1. Download the project:
   - **GitHub:** open the repository → green **Code** button → **Download ZIP**, or
   - use the ZIP file that was submitted.
2. Extract the ZIP.
3. Copy the folder into **`C:\xampp\htdocs\`**.
4. Rename the folder to **`bloodlink`**. The result must be **`C:\xampp\htdocs\bloodlink\index.php`**.

> GitHub's ZIP extracts as `bloodlink-blood-donor-management-main`, so rename it to `bloodlink`.

---

## 5. Create the database (one click import)

1. In the browser, open **http://localhost/phpmyadmin**.
2. Click the **Import** tab at the top.
3. Click **Choose File** and select **`C:\xampp\htdocs\bloodlink\database\schema.sql`**.
4. Scroll down and click **Import** (or **Go**).
5. You should see a green success message. A database called **`bloodlink`** now appears on the left, with 3 tables:
   - `users`
   - `blood_requests`
   - `responses`

The demo users and requests are already inside. Nothing else to configure.

> **Using a MySQL password?** XAMPP's default user is `root` with **no password**, which the project already uses. If you set a password, open `includes/config.php` and change `DB_PASS`.

---

## 6. Open the website and log in

1. Open **http://localhost/bloodlink/**.
2. Click **Login** (top right).
3. Use one of the demo accounts. The password for all of them is **`password123`**.

| Email | Password | Blood group / District | Best for checking |
|---|---|---|---|
| **`rahim@example.com`** | `password123` | O+ / Bogura | Edit and delete **his own** request; see responder phone numbers |
| **`karima@example.com`** | `password123` | A+ / Dhaka | Respond with **"I can donate"**; editing other people's requests is blocked |
| `nusrat@example.com` | `password123` | O- / Bogura | Dashboard with offers on two requests |
| `sajid@example.com` | `password123` | B+ / Rajshahi | Shown as "not eligible yet" (donated recently) |

You can also click **Register** and create a brand-new account.

---

### ✅ 5-minute checklist: try every requirement

| # | Requirement | What to click | What you should see |
|:-:|---|---|---|
| 1 | **Register** | Register → fill the form → **Register** | You land on your dashboard: "Welcome to BloodLink" |
| 2 | **Login / Logout** | Logout → Login with `rahim@example.com` / `password123` | "Welcome back, Rahim Uddin!" |
| 3 | **Create** | **+ New Request** → fill the form → **Post request** | The new request's page opens: "Your blood request is live" |
| 4 | **Read** | **Requests** → choose **O+** and **Bogura** | The list filters at once |
| 5 | **Read (details)** | Click any request card | Full details and the list of donors who responded |
| 6 | **Update** | On your own request → **Edit request** → change bags or status to **Fulfilled** → **Save changes** | "Request updated" and the new values |
| 7 | **Delete** | Dashboard → **Delete** next to a request → confirm | "Request deleted" and it disappears |
| 8 | **Permission check** | Log in as `karima@example.com`, open `http://localhost/bloodlink/request_form.php?id=4` | "You can only edit your own requests" |
| 9 | **Respond** | As Karima, open an **Open** request → **I can donate** | "Thank you!" and her name appears in the list |
| 10 | **Profile update/delete** | **Profile** → change phone or district → **Save profile** | "Profile updated" |
| 11 | **ER diagram** | Open `docs/ER_Diagram.png` | The three tables with their relationships |

---

## 7. Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| Apache won't start, "Port 80 in use" | Skype, IIS or another program is using port 80 | Close that program, or in XAMPP click **Config → Apache (httpd.conf)**, change `Listen 80` to `Listen 8080`, then open `http://localhost:8080/bloodlink/` |
| MySQL won't start, "Port 3306 in use" | Another MySQL is already running | Stop the other MySQL service, or change the port in XAMPP and in `includes/config.php` (`DB_PORT`) |
| **"Database connection failed"** page | MySQL not started, or the database not imported | Start MySQL in XAMPP and repeat [step 5](#5-create-the-database-one-click-import) |
| **404 Not Found** | Folder name or location is wrong | The path must be `C:\xampp\htdocs\bloodlink\index.php` |
| Import error "database exists" | Imported before | Not a problem: the script drops and recreates its tables. Import again to reset the demo data |
| Login says "Wrong email or password" | Typo, or the demo data was changed | Use `password123`, or re-import `schema.sql` to reset |
| "Invalid form token" | The page was open for a long time | Refresh the page and submit again |

---

## 8. (Optional) Run the automated tests

With the site running and a freshly imported database:

```bash
python tests/flow_test.py http://localhost/bloodlink/
```
Expected result: **`29 passed, 0 failed`**. Re-import `schema.sql` afterwards to restore the demo data.

---

## 9. (Optional) Run without XAMPP

If PHP is installed but MySQL is not, you can use SQLite instead:

```bash
cd bloodlink
# Windows PowerShell
$env:BL_DB_DRIVER="sqlite"; php -S localhost:8000
# Linux / macOS
BL_DB_DRIVER=sqlite php -S localhost:8000
```
Open http://localhost:8000. The SQLite database is created automatically with the same demo data.
