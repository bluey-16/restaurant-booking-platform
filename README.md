# Restaurant Booking Platform

Online reservation system for restaurants — customers book tables, staff manage bookings, and the floor stays in sync.

## Overview

A full-stack booking platform built on Laravel. Diners reserve tables through a public booking flow while staff manage reservations, table availability, and restaurant settings from an admin area.

## Key Features

- **Public booking flow** — browse availability and reserve a table
- **Reservation management** — create, update, confirm, and cancel bookings
- **Table & floor handling** — table inventory with capacity and availability
- **Restaurant settings** — opening hours, seating rules, and service config
- **Responsive UI** — Tailwind CSS with Alpine.js interactivity

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel (PHP 8.2+), Eloquent ORM, Blade templates |
| Frontend | Vite, Tailwind CSS, Alpine.js, Axios |
| Database | MySQL / SQLite |
| Testing | PHPUnit |

## Local Setup

### Prerequisites

- PHP 8.2+ with Composer
- Node.js 20+
- MySQL 8 (or SQLite for a quick start)

### 1. Install & configure

```powershell
cd restaurant-booking
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
```

### 2. Run

```powershell
php artisan serve                 # app on http://localhost:8000
npm run dev                       # Vite assets (separate terminal)
```

Open the printed URL, then sign in with the seeded admin account to manage bookings.

## Project Structure

```
restaurant-booking/
  app/            Controllers, models, policies
  database/       Migrations and seeders
  resources/      Blade views, CSS, JS
  routes/         Web routes
  tests/          PHPUnit tests
```
