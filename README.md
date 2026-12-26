# Blood Donation Management

A PHP directory for finding donors by blood group, with a separate administration area for donor records and stock entries.

## How it works

| Source | Responsibility |
| --- | --- |
| [donate_blood.php](donate_blood.php) | Presents the donor registration form. |
| [search_blood_group.php](search_blood_group.php) | Queries `donor_details` by blood group and returns up to five randomly ordered matches. |
| [admin/add_stock.php](admin/add_stock.php) | Collects stock details and submits them to the stock handler. |
| [admin/allstocks.php](admin/allstocks.php) | Displays the stock list. |

## Local setup

1. Use PHP with MySQLi and an isolated MySQL database named `blood`.
2. Review [sql/blood.sql](sql/blood.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `conn.php`, `admin/conn.php` and the separate connection in `search_blood_group.php`. Keep credentials out of commits.
4. From the project root run `php -S 127.0.0.1:8000` and open [home.php](http://127.0.0.1:8000/home.php).

## Walkthrough

Create a fictitious donor, then search for the same blood group. Compare the result with the stock list. A donor match identifies a contact, while inventory is maintained separately.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
