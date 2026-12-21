# ResearchConnect - PHP MVC (mysqli, 2 tables)

## Run it
1. Start MySQL (XAMPP / WAMP / MariaDB).
2. Import the database:  `mysql -u root < database.sql`
   (or use phpMyAdmin > Import > database.sql)
3. Check `config/config.php` (DB user is `root`, password is empty).
4. Start PHP from this folder:  `php -S localhost:8000`
   (XAMPP: copy the folder to `htdocs` and open http://localhost/researchconnect/)
5. Open http://localhost:8000/index.php

Demo login: `researcher@example.com` / `password123`  (role: Researcher)
Other demo accounts are listed on the login page.

## MVC folders
- `models/`       talk to the database (User, CoResearcher) - mysqli prepared statements
- `views/`        HTML pages (login, dashboard, coresearchers, study) + header/footer
- `controllers/`  receive the request, validate, call models, choose a view
- `core/`         Database connection, base Controller, helper functions
- `config/`       settings and dropdown lists
- `index.php`     router (?page=login, dashboard, co-researchers, study-details)

## Tables
- `users`          id, role, email, password (hashed), created_at
- `co_researchers` id, name, email, study, access_level, note, added_by -> users.id, created_at
