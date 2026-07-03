# AI-Solutions Website

A complete, professional multi-page B2B website for **AI-Solutions** — an AI-powered
software start-up based in Sunderland, United Kingdom.

Built with: **PHP 8+**, **PostgreSQL**, **Bootstrap 5.3**, **PDO**, **Vanilla JS/CSS**.

---

## 📁 Project Structure

```
AI-Solutions-Website/
├── index.php            ← Home page
├── about.php            ← About Us
├── services.php         ← Services (3 detailed sections)
├── articles.php         ← Articles grid (6 cards)
├── gallery.php          ← Gallery with filter tabs
├── events.php           ← Upcoming + past events
├── feedback.php         ← Feedback form + display from DB
├── contact.php          ← Full inquiry form + DB insert
├── generate_hash.php    ← ONE-TIME: bcrypt hash generator (delete after use)
├── admin/
│   ├── login.php        ← Admin login (session + bcrypt)
│   ├── dashboard.php    ← Full inquiry management dashboard
│   └── logout.php       ← Session destroy + redirect
├── config/
│   └── db.php           ← PostgreSQL PDO connection
├── includes/
│   ├── header.php       ← Navbar (Bootstrap 5 dark sticky)
│   ├── footer.php       ← 3-column footer + chatbot widget HTML
│   └── auth.php         ← Admin session guard
├── css/
│   └── style.css        ← Full custom stylesheet
├── js/
│   └── script.js        ← Chatbot, gallery filter, modal, animations
├── images/
│   ├── gallery/         ← (place gallery images here)
│   └── events/          ← (place event images here)
└── sql/
    └── ai_solutions.sql ← Full DB schema + seed data
```

---

## ⚙️ Setup Instructions (XAMPP)

### 1. Place Project in htdocs

Copy the entire `AI-Solutions-Website/` folder to:
```
C:\xampp\htdocs\AI-Solutions-Website\
```

### 2. Create the PostgreSQL Database

Open **pgAdmin** or **psql** and run:

```sql
CREATE DATABASE ai_solutions;
```

Then run the schema file:

```bash
psql -U postgres -d ai_solutions -f sql/ai_solutions.sql
```

### 3. Configure Database Credentials

Edit `config/db.php`:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'ai_solutions');
define('DB_USER', 'postgres');
define('DB_PASS', 'your_password'); // ← Change this
```

### 4. Fix the Admin Password Hash

The SQL seed inserts a placeholder hash. To set the correct bcrypt hash for `Admin@123`:

**Option A — Browser:**
1. Visit: `http://localhost/AI-Solutions-Website/generate_hash.php`
2. Copy the generated SQL `UPDATE` statement
3. Run it in pgAdmin/psql

**Option B — CLI:**
```bash
php -r "echo password_hash('Admin@123', PASSWORD_BCRYPT);"
```
Then run:
```sql
UPDATE admin_users SET password_hash = '<paste hash here>' WHERE username = 'admin';
```

> ⚠️ **Delete `generate_hash.php`** from the server after use.

### 5. Enable PostgreSQL in PHP (XAMPP)

In `php.ini`, ensure these lines are uncommented:
```ini
extension=pdo_pgsql
extension=pgsql
```

Restart Apache after saving.

### 6. Visit the Website

| URL | Description |
|-----|-------------|
| `http://localhost/AI-Solutions-Website/` | Home page |
| `http://localhost/AI-Solutions-Website/contact.php` | Contact form |
| `http://localhost/AI-Solutions-Website/feedback.php` | Feedback form |
| `http://localhost/AI-Solutions-Website/admin/login.php` | Admin panel |

---

## 🔐 Admin Credentials

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `Admin@123` |

> Change after first login via pgAdmin.

---

## 🤖 Chatbot Keywords

The floating chatbot responds to: `hello`, `services`, `contact`, `price/pricing/cost`,
`location/where`, `virtual assistant`, `events`, `feedback`, `prototype`, `help`,
`about`, `articles/blog`, `bye/goodbye`, `thank`.

---

## ✅ Features Checklist

- [x] 8 public pages (Home, About, Services, Articles, Gallery, Events, Feedback, Contact)
- [x] Full admin panel (Login, Dashboard, Logout)
- [x] PostgreSQL + PDO prepared statements throughout
- [x] PHP + HTML validation on all forms
- [x] Admin session guard (`auth.php`)
- [x] Bcrypt password hashing + `password_verify()`
- [x] Floating chatbot with keyword responses + Enter key support
- [x] Star rating CSS (reverse flex row, gold on hover/checked)
- [x] Gallery filter tabs (JS-powered)
- [x] Admin modal populated from `data-*` attributes
- [x] Stat counter animation (Intersection Observer)
- [x] Fully mobile responsive (Bootstrap 5 + custom media queries)
- [x] Active nav state on every page
- [x] Shared header/footer via PHP includes
- [x] No lorem ipsum — all content is realistic and relevant
- [x] Bootstrap 5.3 + Bootstrap Icons loaded from CDN
