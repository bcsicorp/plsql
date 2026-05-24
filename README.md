# PL/SQL Documentation Website

A complete, professional, static documentation website for Oracle PL/SQL programming. Built with pure HTML5, TailwindCSS CDN, Vanilla JavaScript, and PrismJS.

## Features

- **62 Topic Pages** covering 13 categories of PL/SQL
- **Dark/Light Mode** with localStorage persistence
- **PrismJS Code Blocks** with syntax highlighting, line numbers, and copy button
- **Responsive Design** — mobile, tablet, and desktop
- **Fixed Sidebar** with search, nested categories, and expand/collapse
- **Interview Questions** on every topic page
- **PHPMailer Contact Form** with SMTP integration
- **Static Content** — no frameworks, no build tools, no dynamic rendering

## Tech Stack

| Technology | Usage |
|------------|-------|
| HTML5 | Structure & content |
| TailwindCSS CDN | Styling |
| Vanilla JavaScript | Interactivity |
| PrismJS CDN | Code syntax highlighting |
| PHP / PHPMailer | Contact form email |

## Project Structure

```
/
├── index.html              # Homepage with topic cards
├── about.html              # About page
├── contact.php             # Contact form (PHPMailer)
├── pages/                  # 62 topic pages
│   ├── introduction/       # 4 pages
│   ├── fundamentals/       # 7 pages
│   ├── control-structures/ # 9 pages
│   ├── sql-in-plsql/       # 3 pages
│   ├── composite-data-types/ # 5 pages
│   ├── cursors/            # 6 pages
│   ├── exceptions/         # 3 pages
│   ├── procedures-functions/ # 6 pages
│   ├── packages/           # 4 pages
│   ├── triggers/           # 7 pages
│   ├── dynamic-sql/        # 3 pages
│   ├── oracle-packages/    # 3 pages
│   └── security/           # 2 pages
├── css/
│   ├── style.css           # Custom styles
│   └── prism-theme.css     # PrismJS theme (light/dark)
├── js/
│   ├── script.js           # All interactive features
│   └── theme.js            # Dark/light mode system
├── php/
│   ├── config.php          # SMTP configuration
│   └── mailer.php          # PHPMailer integration
└── assets/
    ├── images/
    └── icons/
```

## Setup

### Static Pages (No PHP)

Simply open `index.html` in a browser or serve with any static file server:

```bash
# Python
python3 -m http.server 8000

# PHP built-in server
php -S localhost:8000

# VS Code Live Server extension
```

### Contact Form (PHP Required)

1. Install PHPMailer:
   ```bash
   composer require phpmailer/phpmailer
   ```

2. Update `php/config.php` with your SMTP credentials:
   ```php
   'username' => 'your-email@gmail.com',
   'password' => 'your-app-password',
   ```

3. For Gmail, create an [App Password](https://myaccount.google.com/apppasswords).

4. Serve with PHP:
   ```bash
   php -S localhost:8000
   ```

## Topics Covered

1. **Introduction** — What is PL/SQL, Architecture, Pluggable Database, HR Schema
2. **Fundamentals** — Anonymous Blocks, Variables, Data Types, %TYPE, Comments, Scope, Bind Variables
3. **Control Structures** — IF, Nested IF, CASE, Loops, WHILE, FOR, Nested Loops, CONTINUE, GOTO
4. **SQL in PL/SQL** — SELECT INTO, DML Operations, Sequences
5. **Composite Data Types** — Records, Collections, VARRAYs, Nested Tables, Associative Arrays
6. **Cursors** — Explicit, Parameterized, Attributes, FOR UPDATE, WHERE CURRENT OF, REF Cursors
7. **Exceptions** — Predefined, User-Defined, RAISE_APPLICATION_ERROR
8. **Procedures & Functions** — Stored Procedures, Functions, Parameters, Overloading, Local Subprograms, Pipelined Functions
9. **Packages** — Specification, Body, State, Forward Declaration
10. **Triggers** — DML, BEFORE/AFTER, Statement/Row, :NEW/:OLD, INSTEAD OF, Compound, Mutating Table
11. **Dynamic SQL** — EXECUTE IMMEDIATE, Dynamic PL/SQL, DBMS_SQL
12. **Oracle Packages** — DBMS_OUTPUT, UTL_FILE, UTL_MAIL
13. **Security** — Definer Rights, Invoker Rights

## Developer

**Abhay Kumar** — Full Stack Developer

- Portfolio: [abhay.bcsicorp.in](https://abhay.bcsicorp.in/)
- LinkedIn: [linkedin.com/in/abhay-kumar](https://linkedin.com/in/abhay-kumar)
- Email: abhay.fsd.dev@gmail.com

## License

This project is for educational purposes.
