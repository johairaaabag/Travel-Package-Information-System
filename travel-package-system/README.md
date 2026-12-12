# Travel Package Information System

A basic PHP + MySQL (PDO) CRUD system for a small tour organizer's travel packages (category, price, and available seats). Records are stored in one MySQL table and can be created, listed, viewed, edited, and deleted.

## Requirements

Local PHP server with PDO MySQL support and a MySQL database (for example, XAMPP with Apache and MySQL running).

## Database

Database name: `travel_package_db`  
Main table: `packages`

## Setup

1. Place the `travel-package-system` folder in the local web server's document root (for XAMPP: `C:\xampp\htdocs\`).
2. Import `database.sql` (for example, open `http://localhost/phpmyadmin/`, choose **Import**, select `database.sql`, then click **Import** / **Go**). The file drops and recreates the `packages` table, so re-importing always restores the three sample records.
3. Set local credentials and the database name in `config.php`. The defaults are host `127.0.0.1`, database `travel_package_db`, username `root`, and an empty password; change them only if your local MySQL setup is different.
4. Open the local URL below.

## Local URL

http://localhost/travel-package-system/index.php

## Features

Create, list, view, edit, delete, and case-specific validation.

## Validation Rules (create and edit)

- All four fields are required; values containing only spaces are rejected.
- Package Name: maximum 100 characters. Category: maximum 50 characters.
- Price must be a number greater than or equal to zero with at most two decimal places (for example `750.50`; `-1` and `12.345` are rejected). Prices are displayed with two decimal places using `number_format($record['price'], 2)`.
- Available Seats must be a whole number greater than or equal to zero; zero is valid and decimals such as `1.5` are rejected.

## Files

- `config.php` — database settings, the PDO connection (`$pdo`), shared layout and validation helpers (CSS is embedded here)
- `index.php` — lists records with Add New, View, Edit, and Delete links
- `create.php` — empty form on GET; validates and inserts on POST
- `view.php` — shows all fields of one record
- `edit.php` — filled form on GET; validates and updates only the selected ID on POST
- `delete.php` — confirmation on GET; deletes only after a POST confirmation
- `database.sql` — database, table, and three fictional sample records
- `README.md` — this file

## Sample Records

- Mystic Lake Lanao Retreat — Local Tour — 750.50 — 20
- Coral Kingdom Island Voyage — Beach — 3200.00 — 12
- Highland Summit Expedition — Adventure — 1850.75 — 8

## Suggested Checks

1. Create the sample package (Mystic Lake Lanao Retreat) and confirm the displayed price is `750.50`.
2. Change its price to `800.00` and available seats to `0`; confirm both changes are saved.
3. Try a negative price, price `12.345`, or available seats `1.5`; confirm PHP rejects the input without saving it.
4. Delete the sample package after confirmation; confirm the other packages remain.