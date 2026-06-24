# URL Shortener Application

A multi-tenant URL Shortener application built with Laravel.

## Features

### Super Admin

* Create Companies
* Invite Users (Admin / Member)
* View all short URLs across all companies

### Admin

* Invite Users to their company
* Create Short URLs
* View URLs belonging to their company

### Member

* Create Short URLs
* View URLs belonging to their company

## Tech Stack

* Laravel 12.62
* PHP 8.2.12
* MySQL
* Bootstrap
* Composer 2.5.1
* Pest Testing
* Laravel Breeze
* Vite
* Node 24.17
* Npm 11.13
* Chatgpt

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd url-shortener
```

Install dependencies:

```bash
composer install
```

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure database credentials in `.env`.

Run migrations:

```bash
php artisan migrate
```

Seed Super Admin:

```bash
php artisan db:seed
```

Start the application:

```bash
php artisan serve
```

## Default Super Admin

Use the credentials configured in the seeder.

## After Sending Invitation link

```text
http://127.0.0.1:8000/register/tokenid -> for accepting the Invitation
```

## URL Redirection

Short URLs redirect users to the original URL.

Example:

```text
http://127.0.0.1:8000/abc123
```

## Testing

Run all tests:

```bash
php artisan test
```

Run a specific test:

```bash
php artisan test --filter="admin sees only urls from own company"
```

## Database Structure

### Companies

Stores company information.

### Users

Stores users and roles.

Roles:

* super_admin
* admin
* member

### Invitations

Stores user invitation records.


### Short URLs

Stores:

* Original URL
* Short Code
* Company
* User

## Authorization Rules

| Role        | Create Company | Invite Users | Create URL | View URLs    |
| ----------- | -------------- | ------------ | ---------- | ------------ |
| Super Admin | Yes            | Yes          | No         | All          |
| Admin       | No             | Yes          | Yes        | Company Only |
| Member      | No             | No           | Yes        | Company Only |

## Author

Assignment completed using Laravel and Pest.

ChatGPT helped me understand and write 
