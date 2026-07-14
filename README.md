# Easily Travel Fly

Easily Travel Fly is a full-stack Laravel web application developed for domestic and international flight ticket booking. The platform provides separate dashboards for customers and administrators, enabling flight management, booking management, and ticket delivery through a centralized web interface. The payment workflow is currently handled manually via WhatsApp while Midtrans integration is being prepared.

**Live Website**

https://easilytravelfly.com

---

# Features

### Customer Features

- Search available domestic and international flights.
- Book flight tickets through a simple booking process.
- View booking history from the customer dashboard.
- Receive tickets and booking notes directly within the dashboard.
- Continue payment confirmation through WhatsApp.

### Administrator Features

- Manage airlines.
- Manage airports.
- Create, edit, and manage flight schedules.
- View and manage customer bookings.
- Send tickets and additional notes to customers through the admin dashboard.

### Payment

- Manual payment confirmation via WhatsApp.
- Midtrans payment gateway is prepared and will be integrated after business verification is completed.

### User Interface

- Responsive design for desktop and mobile devices.
- Interactive components built with Swiper.js.
- Fast frontend asset compilation using Vite.

---

# Application Overview

The application is built using Laravel with Blade templating for server-side rendering.

Customers can browse available flights, submit bookings, and monitor their booking status through a personal dashboard. Administrators manage operational data including airlines, airports, flight schedules, customer bookings, and ticket distribution from a dedicated administration panel.

The project is designed to support future online payment integration while maintaining a functional manual booking workflow.

---

# Local Development

## Prerequisites

Before running the project, ensure the following software is installed:

- PHP 8.2 or newer
- Composer
- Node.js and npm
- MySQL or another supported database

---

## Installation

### Clone the Repository

```bash
git clone https://github.com/yourusername/easilytravelfly.git

cd easilytravelfly
```

### Install Dependencies

```bash
composer install

npm install
```

### Configure Environment

```bash
cp .env.example .env

php artisan key:generate
```

Configure your database connection inside the `.env` file.

### Start the Development Server

```bash
php artisan serve
```

### Start the Vite Development Server

```bash
npm run dev
```

---

# Production Build

Generate optimized frontend assets before deploying the application.

```bash
npm run build
```

---

# Technologies & Libraries

## Backend

- Laravel
- PHP

## Frontend

- Blade
- Tailwind CSS
- Vite

## Database

- MySQL

## Payment

- Midtrans (integration in progress)
- WhatsApp (current payment confirmation)

## Interactive Components

- Swiper.js

---

# Notes

- Flight tickets are currently delivered through the user dashboard after administrator verification.
- Online payment via Midtrans is planned and will be enabled after the business verification process is completed.
- Until then, payment confirmation is handled manually through WhatsApp.

---

# License

This project is proprietary. All rights reserved.
