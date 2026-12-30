# TailorsMate

A PHP and MySQL web application that helps a tailoring shop keep its customers, body measurements and sewing orders in one place.

**Status:** working prototype for local use. It has no login yet, so do not host it publicly or store real customer data on a shared server.

## The problem

Measurements and part-payments kept in notebooks are easy to lose and slow to look up. TailorsMate links each customer to their measurements and orders, and works out the balance owed.

## Features

- Add, edit, list and delete customers, measurements and orders
- Measurement fields that change with the garment type (shirt, kaftan, suit, dress, blouse, skirt, trousers)
- Order dates, status, amount paid and automatically calculated balance
- Dashboard totals for customers, measurements and orders
- Prepared statements, escaped output, and CSRF-protected forms and deletes

## Technology

PHP 8 with PDO, MySQL or MariaDB, HTML, CSS and plain JavaScript. There are no external dependencies.

## Installation

1. Copy the project into your web root, for example `C:\xampp\htdocs\TailorsMate`.
2. Start Apache and MySQL in XAMPP.
3. Import `database.sql` with phpMyAdmin or `mysql -u root < database.sql`. It creates `tailorsmate_db` and its three tables.
4. Open `http://localhost/TailorsMate/`.

## Configuration

The defaults suit a local XAMPP install. Set these environment variables to override them:

| Variable | Default |
| --- | --- |
| `DB_HOST` | `localhost` |
| `DB_NAME` | `tailorsmate_db` |
| `DB_USER` | `root` |
| `DB_PASS` | empty |

## Testing

With the application running against a test database:

```bash
php -S 127.0.0.1:8000 &
BASE_URL=http://127.0.0.1:8000 tests/smoke.sh
```

## Known limitations

- No user accounts or access control
- No search or pagination
- No photographs or receipts

## Author

Roland Kitsi
