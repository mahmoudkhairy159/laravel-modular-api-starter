# Laravel-Modular-Project-Initialization
> A powerful, scalable, and multilingual content management system built with Laravel's modular architecture

[![Laravel](https://img.shields.io/badge/Laravel-12.0-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Docker](https://img.shields.io/badge/Docker-Ready-blue.svg)](https://docker.com)
[![Build Status](https://img.shields.io/badge/Build-Passing-brightgreen.svg)](#)

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Schema](#database-schema)
- [API Documentation](#api-documentation)


## Overview

This Laravel Modular CMS Platform is a robust, enterprise-grade content management system designed with scalability and maintainability in mind. Built using Laravel's modular architecture, it provides a comprehensive foundation for building complex web applications with multi-language support, user management, and extensive API capabilities.

The system is designed to handle various types of content management scenarios, from simple websites to complex multi-tenant applications, with built-in support for geographic data management, contact handling, and FAQ systems.

## Features

### 🏗️ **Modular Architecture**
- Clean separation of concerns with independent modules
- Easy to extend and maintain
- Reusable components across different projects

### 🌍 **Multi-Language Support**
- Built-in localization for English, Arabic, and German
- Translatable content with fallback mechanisms
- RTL (Right-to-Left) language support

### 👥 **Advanced User Management**
- Complete user authentication and authorization
- User profiles with customizable fields
- Role-based access control (RBAC)
- JWT token-based API authentication
- User banning and blocking capabilities

### 🌐 **Geographic Data Management**
- Complete country, state, and city database
- Geographic coordinates and geometry support
- Address management with location services

### 📱 **Mobile App Support**
- Firebase Cloud Messaging (FCM) integration
- Push notification system
- Mobile-optimized API endpoints
- Guest mode support for mobile applications

### 🔧 **Admin Panel Features**
- Comprehensive administrative interface
- Content management system
- User management dashboard
- System configuration management

### 🔒 **Security Features**
- JWT authentication for APIs
- Rate limiting and throttling
- Input validation and sanitization
- CSRF protection
- SQL injection prevention

### 📊 **Performance Optimizations**
- Redis caching integration
- Database query optimization
- Image optimization and processing
- Background job processing with queues

## Tech Stack

### **Backend**
- **Framework**: Laravel 12.0
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0+
- **Cache**: Redis
- **Queue**: Laravel Queues with Redis driver

### **Key Packages**
- **Modules**: `nwidart/laravel-modules` - Modular architecture
- **Authentication**: `php-open-source-saver/jwt-auth` - JWT authentication
- **Localization**: `astrotomic/laravel-translatable` - Multi-language support
- **Repository**: `prettus/l5-repository` - Repository pattern implementation
- **Filtering**: `tucker-eric/eloquentfilter` - Advanced query filtering
- **File Storage**: `league/flysystem-aws-s3-v3` - S3 file storage
- **Notifications**: `laravel-notification-channels/fcm` - Firebase notifications
- **Slugs**: `cviebrock/eloquent-sluggable` - SEO-friendly URLs
- **Banning**: `cybercog/laravel-ban` - User banning system

### **Development Tools**
- **Debug**: `laravel/telescope` - Application debugging
- **Testing**: `phpunit/phpunit` - Unit and feature testing
- **Code Style**: `laravel/pint` - Code formatting
- **Containerization**: Docker & Docker Compose

### **Frontend Assets**
- **Build Tool**: Vite
- **Styling**: CSS3 with modern features
- **JavaScript**: ES6+ modules

## Project Structure

```
├── app/                          # Core application files
│   ├── Helpers/                  # Global helper functions
│   ├── Http/                     # HTTP layer (controllers, middleware)
│   ├── Models/                   # Eloquent models
│   ├── Traits/                   # Reusable traits
│   └── Types/                    # Type definitions
├── Modules/                      # Modular application components
│   ├── Admin/                    # Admin panel module
│   ├── Area/                     # Geographic data module
│   ├── ContactMessage/           # Contact form module
│   ├── Core/                     # Core functionality module
│   ├── FAQs/                     # FAQ management module
│   ├── User/                     # User management module
│   └── UserNotification/         # Notification system module
├── database/                     # Database migrations and seeders
├── config/                       # Application configuration
├── resources/                    # Views, assets, and translations
├── routes/                       # Application routes
├── tests/                        # Application tests
└── docker-compose.dev.yml        # Development environment setup
```

### Module Structure
Each module follows a consistent structure:
```
Module/
├── App/
│   ├── Http/Controllers/         # Module controllers
│   ├── Models/                   # Module models
│   ├── Repositories/             # Repository classes
│   ├── Transformers/             # Data transformation
│   └── Filters/                  # Query filters
├── config/                       # Module configuration
├── database/                     # Module migrations and seeders
├── routes/                       # Module routes
├── resources/                    # Module views and assets
└── tests/                        # Module tests
```

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- MySQL 8.0+ or MariaDB 10.4+
- Redis (optional, for caching)

### Local Development Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/laravel-modular-cms.git
   cd laravel-modular-cms
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Generate JWT secret**
   ```bash
   php artisan jwt:secret
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start development server**
   ```bash
   php artisan serve
   ```

### Docker Setup

1. **Build and start containers**
   ```bash
   docker-compose -f docker-compose.dev.yml up -d
   ```

2. **Install dependencies inside container**
   ```bash
   docker exec -it dev-envirdian-app composer install
   docker exec -it dev-envirdian-app php artisan key:generate
   docker exec -it dev-envirdian-app php artisan migrate
   docker exec -it dev-envirdian-app php artisan db:seed
   ```

## Configuration

### Environment Variables

Create a `.env` file with the following key configurations:

```env
# Application
APP_NAME="Laravel Modular CMS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_modular_cms
DB_USERNAME=root
DB_PASSWORD=

# Cache & Sessions
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# JWT Authentication
JWT_SECRET=your-jwt-secret-key
JWT_TTL=60

# Firebase (for push notifications)
FIREBASE_CREDENTIALS=path/to/firebase-credentials.json
FCM_SERVER_KEY=your-fcm-server-key

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls

# File Storage
FILESYSTEM_DISK=local
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=

# Social Media Integration
FACEBOOK_APP_ID=
FACEBOOK_APP_SECRET=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
```

### Key Configuration Files

- `config/app.php` - Application settings
- `config/database.php` - Database connections
- `config/cache.php` - Cache configuration
- `config/queue.php` - Queue configuration
- `config/mail.php` - Mail settings

## Database Schema

The application uses a modular database structure with the following key entities:

### Core Tables

#### Users Management
```sql
-- Users table with profile information
users (
    id, name, slug, email, password, image, status, active, blocked,
    nationality_id, country_id, city_id, 
    password_updated_at, verified_at, last_login_at, banned_at,
    created_by, updated_by, remember_token, created_at, updated_at
)

-- User profiles with additional information
user_profiles (
    id, user_id, phone, address, date_of_birth, gender, bio,
    created_at, updated_at
)

-- User authentication tokens
fcm_tokens (
    id, user_id, token, device_type, device_id, created_at, updated_at
)
```

#### Geographic Data
```sql
-- Countries with coordinates and geometry
countries (
    id, code, phone_code, longitude, latitude, geometry,
    status, created_by, updated_by, created_at, updated_at, deleted_at
)

-- States/provinces within countries
states (
    id, country_id, code, longitude, latitude, geometry,
    status, created_by, updated_by, created_at, updated_at, deleted_at
)

-- Cities within states
cities (
    id, state_id, longitude, latitude, geometry,
    status, created_by, updated_by, created_at, updated_at, deleted_at
)
```

#### Content Management
```sql
-- FAQ topics for categorization
faq_topics (
    id, status, created_by, updated_by, created_at, updated_at, deleted_at
)

-- FAQ entries
faqs (
    id, topic_id, status, created_by, updated_by, 
    created_at, updated_at, deleted_at
)

-- Contact messages from users
contact_messages (
    id, name, phone, email, message, seen, ip, created_at, updated_at
)
```

### Database Relationships Diagram

```mermaid
erDiagram
    users {
        id bigint PK
        name string
        email string UK
        password string
        nationality_id bigint FK
        country_id bigint FK
        city_id bigint FK
        status boolean
        active boolean
        blocked boolean
    }
    
    countries {
        id bigint PK
        code string UK
        phone_code string
        longitude decimal
        latitude decimal
        geometry json
        status tinyint
    }
    
    states {
        id bigint PK
        country_id bigint FK
        code string
        longitude decimal
        latitude decimal
        geometry json
        status tinyint
    }
    
    cities {
        id bigint PK
        state_id bigint FK
        longitude decimal
        latitude decimal
        geometry json
        status tinyint
    }
    
    user_profiles {
        id bigint PK
        user_id bigint FK
        phone string
        address text
        date_of_birth date
        gender enum
        bio text
    }
    
    faqs {
        id bigint PK
        topic_id bigint FK
        status tinyint
        created_by bigint FK
        updated_by bigint FK
    }
    
    faq_topics {
        id bigint PK
        status tinyint
        created_by bigint FK
        updated_by bigint FK
    }
    
    contact_messages {
        id bigint PK
        name string
        phone string
        email string
        message text
        seen tinyint
        ip string
    }
    
    users ||--o{ user_profiles : "has profile"
    users ||--o| countries : "nationality"
    users ||--o| countries : "country"
    users ||--o| cities : "city"
    countries ||--o{ states : "contains"
    states ||--o{ cities : "contains"
    faq_topics ||--o{ faqs : "categorizes"
    users ||--o{ faqs : "created by"
    users ||--o{ faqs : "updated by"
```

## API Documentation

### Authentication Endpoints

```http
POST /api/auth/login
POST /api/auth/register
POST /api/auth/logout
POST /api/auth/refresh
POST /api/auth/me
POST /api/auth/forgot-password
POST /api/auth/reset-password
```

### User Management

```http
GET    /api/users              # List users
POST   /api/users              # Create user
GET    /api/users/{id}         # Get user details
PUT    /api/users/{id}         # Update user
DELETE /api/users/{id}         # Delete user
```

### Geographic Data

```http
GET /api/countries             # List countries
GET /api/countries/{id}/states # Get states by country
GET /api/states/{id}/cities    # Get cities by state
```

### Content Management

```http
GET    /api/faqs               # List FAQs
POST   /api/faqs               # Create FAQ
GET    /api/faqs/{id}          # Get FAQ details
PUT    /api/faqs/{id}          # Update FAQ
DELETE /api/faqs/{id}          # Delete FAQ

POST   /api/contact-messages   # Submit contact message
GET    /api/contact-messages   # List contact messages (admin)
```

### API Response Format

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "message": "Operation completed successfully",
    "meta": {
        "pagination": {
            "total": 100,
            "per_page": 15,
            "current_page": 1,
            "last_page": 7
        }
    }
}
```

