# Everest Booking System

A modern PHP-based event venue and service booking platform.

## Project Structure

```
├── app/                          # Application logic
│   ├── api/                      # API endpoints
│   ├── config/                   # Configuration files (database, auth)
│   ├── components/               # Reusable components (header, footer)
│   ├── layouts/                  # Layout templates
│   ├── pages/                    # Frontend pages
│   ├── routes/                   # Route definitions
│   └── services/                 # Business logic services
├── public/                       # Public assets
│   ├── css/                      # Stylesheets
│   ├── images/                   # Images and galleries
│   ├── js/                       # JavaScript files
│   └── index.php                 # Public entry point
├── database_complete.sql         # Database schema
├── index.php                     # Root entry point
├── router.php                    # Development server router
└── LICENSE                       # License information
```

## Quick Start

### Prerequisites

- PHP 7.4+
- MySQL 5.7+
- Web server (Apache, Nginx, or PHP built-in server)

### Installation

1. **Database Setup**

   ```bash
   mysql -u root -p < database_complete.sql
   ```

2. **Configure Database Connection**
   Edit `app/config/db.php` and update:

   - `$servername` - MySQL server
   - `$username` - MySQL user
   - `$password` - MySQL password
   - `$dbname` - Database name

3. **Start Development Server**

   ```bash
   php -S localhost:8000 router.php
   ```

4. **Access the Application**
   Open your browser and visit: `http://localhost:8000`

## Core Features

- **User Management** - Registration, login, and profile management
- **Venue Booking** - Browse and book event venues
- **Service Directory** - Catering, photography, styling, and other services
- **Booking Management** - Track and manage bookings
- **Admin Dashboard** - Manage venues, services, and bookings
- **Payment Processing** - Downpayment and payment tracking
- **Contact System** - Customer inquiries and messaging

## API Endpoints

- `/api/venues.php` - Venue management
- `/api/bookings.php` - Booking operations
- `/api/services.php` - Service information
- `/api/downpayments.php` - Payment management
- `/api/admin/` - Admin operations

## Key Files

- `app/config/db.php` - Database connection
- `app/config/auth.php` - Authentication configuration
- `app/services/` - Core business logic
- `app/api/` - REST API implementation

## Support

For questions or issues, review the database schema in `database_complete.sql` for the complete system structure.
