# Blog CRUD Application
**ApexPlanet Software Pvt. Ltd. — Web Development Internship (PHP, MySQL, 45 Days)**

A simple blog application built to complete all five internship tasks: environment
setup, CRUD with authentication, search & pagination, security hardening, and final
integration/testing.

## Tech Stack
- PHP (PDO for all database access)
- MySQL
- Vanilla CSS (no external framework required)

## Project Structure
```
blog-crud-app/
├── config/
│   └── db.php              # PDO connection
├── includes/
│   └── auth.php            # session, CSRF, role helpers
├── database/
│   └── schema.sql          # database + tables + seed admin user
├── assets/
│   └── style.css
├── index.php                # list posts, search, pagination
├── register.php              # user registration
├── login.php                 # user login
├── logout.php
├── post_create.php           # Create
├── post_edit.php             # Update
└── post_delete.php           # Delete
```

## Task 1 — Environment Setup
1. Install XAMPP / WAMP / MAMP and start Apache + MySQL.
2. Copy this folder into your server's web root (e.g. `htdocs/blog-crud-app`).
3. Confirm `http://localhost` loads before proceeding.
4. Initialize git and make the first commit:
   ```
   git init
   git add .
   git commit -m "Initial commit: project structure"
   ```

## Task 2 — Basic CRUD Application
1. Import the schema:
   ```
   mysql -u root -p < database/schema.sql
   ```
   This creates the `blog` database, `users` and `posts` tables, and a seed admin
   account:
   - **Username:** `admin`
   - **Password:** `Admin@123`

   *(Change this password after your first login — see Task 4.)*
2. Update `config/db.php` with your MySQL credentials if they differ from the
   XAMPP defaults (`root` / blank password).
3. Visit `http://localhost/blog-crud-app/index.php`. Register a new account or log
   in as admin, then create, edit, and delete posts.

## Task 3 — Advanced Features
- **Search:** the search box on the homepage matches post titles and content
  (`index.php`).
- **Pagination:** 5 posts per page, with page-number navigation at the bottom of
  the list.
- **UI:** clean, responsive CSS in `assets/style.css` (no build step required).

## Task 4 — Security Enhancements
- **Prepared statements:** every query in the app uses PDO parameter binding —
  no raw string concatenation of user input anywhere.
- **Password hashing:** `password_hash()` / `password_verify()` (bcrypt), never
  plain text.
- **Form validation:** server-side checks on every form (`register.php`,
  `post_create.php`, `post_edit.php`); HTML5 attributes provide client-side
  validation as well.
- **CSRF protection:** every POST form carries a per-session CSRF token verified
  before any write.
- **Roles & permissions:** `users.role` is `admin` or `editor`. Editors can only
  edit/delete their own posts; admins can manage any post.
- **Other hardening:** all output is escaped with `htmlspecialchars()`, session
  ID is regenerated on login (fixation prevention), and DB errors are logged
  server-side rather than shown to visitors.

## Task 5 — Final Project & Testing
Before recording your submission video, walk through this checklist:
- [ ] Register a new account, log out, log back in.
- [ ] Create, edit, and delete a post as that account.
- [ ] Confirm an editor cannot edit another user's post (should get "Access denied").
- [ ] Log in as `admin` and confirm admin *can* edit/delete any post.
- [ ] Search for a keyword that exists in only some posts; confirm results filter correctly.
- [ ] Create 6+ posts and confirm pagination controls appear and work.
- [ ] Try submitting a form with an empty title/content — confirm validation errors show.
- [ ] Try visiting `post_edit.php?id=999` (nonexistent) — confirm a clean 404 message, not a raw error.

## Submission Steps (per ApexPlanet's process)
1. Screen-record yourself demoing the checklist above.
2. Upload the recording to LinkedIn under your profile's "Featured" section, then copy the video link.
3. Push this repository to a **public** GitHub repo and copy the link.
4. Log in to the ApexPlanet internship portal → **Manage Task** → verify with your
   offer letter ID and email → paste both links → submit.
