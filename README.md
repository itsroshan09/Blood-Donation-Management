# Blood Donation Management

A PHP directory for finding donors by blood group, with a separate administration area for donor records and stock entries.

**PHP · MySQL · MySQLi**

## Why I built this

I wanted to understand why a donor directory and an inventory system need separate records. A person may be willing to donate while a storage location has no available stock. The two questions need different forms, queries and permissions.

## How it works

| Source | Responsibility |
| --- | --- |
| [donate_blood.php](donate_blood.php) | Presents the donor registration form. |
| [search_blood_group.php](search_blood_group.php) | Queries `donor_details` by blood group and returns up to five randomly ordered matches. |
| [admin/add_stock.php](admin/add_stock.php) | Collects stock details and submits them to the stock handler. |
| [admin/allstocks.php](admin/allstocks.php) | Displays the stock list. |

## Design decisions and trade-offs

The public flow writes contact and blood-group fields to `donor_details`. The search query filters by group, randomizes the result and limits it to five entries. That makes the list manageable but means repeated searches can return different people. It also means the number displayed cannot be used as an inventory count.

The stock form captures quantity, donation and expiry dates, and collection and storage locations. It is a separate administrative write with its own lifecycle.

## Trace the two writes

| Entry form | Handler | Data stored |
| --- | --- | --- |
| Donor form | [savedata.php](savedata.php) | Contact details, age, gender, blood group and address |
| Inventory form | [process_addstock.php](admin/process_addstock.php) | Group, quantity, dates and locations |

Only synthetic records belong in this exercise. The search is an exact group lookup and makes no clinical determination.

## Local setup

### 1. Get the source

```sh
git clone https://github.com/itsroshan09/Blood-Donation-Management.git
cd Blood-Donation-Management
```

### 2. Prepare the database

1. Use PHP with MySQLi and an isolated MySQL database named `blood`.
2. Review [sql/blood.sql](sql/blood.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `conn.php`, `admin/conn.php` and the separate connection in `search_blood_group.php`. Keep credentials out of commits.

In a local MySQL session with database creation privileges, create a fresh schema. Save only the reviewed table and index definitions to a separate file outside the web root. Replace the example path below with that file.

```sql
CREATE DATABASE blood CHARACTER SET utf8mb4;
USE blood;
SOURCE C:/demo/schema-only.sql
SHOW TABLES;
```

Check `donor_details`, `bloodstocks` and `admin_info`. The stock insert refers to `BloodStocks`, while `sql/blood.sql` defines `bloodstocks`. On a case-sensitive MySQL installation align the identifiers in your local copy. Review the separate connection in `savedata.php` as well.

### 3. Serve the application

Run `php -m` to check that `mysqli` is enabled in the CLI runtime. From the project root run `php -S 127.0.0.1:8000` and open [home.php](http://127.0.0.1:8000/home.php). Stop the local server with Ctrl+C when you finish.

## Walkthrough

Create a fictitious donor, then search for the same blood group. Compare the result with the stock list. A donor match identifies a contact, while inventory is maintained separately.

## What to verify

These are manual checks for a local build.

| Scenario | What to inspect |
| --- | --- |
| Six fictitious donors in one group | Check that a single search returns at most five contacts. |
| Group with no matching donor | Inspect the empty-result state without drawing any conclusion about physical stock. |
| Add inventory only | The stock list should change independently of the donor directory. |

## What I would improve next

Move database access into a shared configuration module, use bound parameters, protect contact details and record donor consent. For stock, I would track individual batches, expiry and withdrawals with a separate audit trail.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
