# PHP URL Shortener (Pure PHP + MVC + PDO)

A simple and clean **URL Shortener** built with **pure PHP**, organized in **MVC structure**, using **PDO** for secure database access (prepared statements).  
It’s lightweight, framework-free, and ready to deploy or extend.

---

## Features

- **Secure PDO** (protection against SQL Injection)
- **MVC Architecture** (Models, View, Controllers)
- **PSR-4 Autoloading** via Composer
- **Link Expiration** (auto-invalid after X days)
- **Click Counter** (increments on each redirect)
- **RESTful API Endpoints** for CRUD operations
- Built with **pure PHP 8+**, no frameworks required

---

## Install dependencies

composer dump-autoload

---

## Configure database

Edit app/Config/config.php and update your database credentials:
'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'dbname' => 'shortener',
    'user' => 'root',
    'pass' => '',
]

---

## Create database and import schema

Create database and import schema
CREATE DATABASE shortener;
USE shortener;
SOURCE sql/schema.sql;

---

Run the PHP development server
php -S localhost:8000 -t public

---

## API Endpoints
1. Create short URL

POST /api/v1/shorten

Request Body (JSON):
{
  "url": "https://example.com/some/long/path",
  "expires_in_days": 3
}

Response:
{
  "short_url": "http://localhost:8000/aB9xQ2"
}


2. Redirect to original URL

GET /{short_code}
Redirects (HTTP 301) to the original long URL.
If expired → returns 410 Gone.


3. List all URLs

GET /api/v1/urls

Response:
[
  {
    "id": 1,
    "original_url": "https://example.com",
    "short_code": "aB9xQ2",
    "clicks": 5,
    "created_at": "2025-11-03 21:14:22",
    "expires_at": null
  }
]


4. Delete a URL

DELETE /api/v1/urls/{id}

Response:
{"deleted": true}


## How Expiration Works

When creating a link, you can specify "expires_in_days" in the POST body.
If set, the system saves expires_at in the database.
After the expiration time passes, any request to that short URL returns:

HTTP 410 Gone
Link expired

---

## Technologies Used

Component		Description
Language		PHP 8+
Database		MySQL / MariaDB
Database Layer	PDO (prepared statements)
Autoloading		Composer (PSR-4)
Web Server		Apache / PHP built-in server

---

## Example CURL Requests

Create a new short URL:

curl -X POST http://localhost/api/v1/shorten -H "Content-Type: application/json" -d "{\"url\":\"http://localhost/some/very/long/path\", \"expires_in_days\": 1}"

---

## List all URLs:

curl http://localhost/api/v1/urls

---

## Delete a URL by ID:

curl -X DELETE http://localhost/api/v1/urls/1

---

## Security Notes

All SQL queries use prepared statements → no SQL Injection.

Invalid or expired URLs return proper HTTP status codes.

Inputs are validated with filter_var(..., FILTER_VALIDATE_URL).

---

## Author

Somayeh Shafiee

Backend Developer (PHP / Laravel)
[sshafiee.88@gmail.com]

https://www.linkedin.com/in/somayeh-shafiee/

https://github.com/ssmShafiee/

