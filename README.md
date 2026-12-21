# 📦 Laravel API – Car Rental System

This repository contains the backend API for our SAE S4.A.01 car rental project, developed in Laravel (RESTful). The API allows users to register, login, book cars, and enables agents/administrators to manage clients, vehicles, reservations, PDF documents, etc.

![Reservation management in the Angular client that uses this API](images/frontend.png)

*The API in use, through its Angular client: [location-voiture-angular](https://github.com/Rayane0001/location-voiture-angular).*

## 🚀 Overview

The API offers robust features for managing a car rental fleet, including:
- Secure authentication via tokens (Laravel Sanctum)
- Role management (Client, Agent, Admin)
- Car reservations between different agencies
- PDF document generation (pickup contract, return statement...)
- Email notifications with attachments
- Dynamic management of users, cars, agencies, options, guarantees
- Contract amendments system
- Vehicle pickup/return system handled by agents

## 📊 Self-Assessment

| Element | Progress |
|---------|----------|
| Clean RESTful architecture | ✅ 95% |
| Laravel API controllers | ✅ 95% |
| Security (Sanctum, middleware, roles) | ✅ 95% |
| Complex Eloquent relationships | ✅ 95% |
| PDF generation / Emails | ✅ 95% |
| Complete seeders / Migrations | ✅ 95% |
| Dockerization | ✅ 95% |
| GitLab CI/CD | ✅ 95% |

--> There are probably still some bugs, but most features are implemented and tested.

## 👥 Task Distribution

| Feature / File | Rayane Rousseau | Sacha Faucquet |
|----------------|-----------------|----------------|
| Laravel API (models, controllers, routes) | 10% | 90% |
| Security & Authentication (Sanctum, roles) | 10% | 90% |
| PDF generation & emails | 20% | 80% |
| Dockerization & CI/CD | 100% | 0% |
| Testing & Validation | 50% | 50% |
| README, UML, Git Organization | 50% | 50% |

## 🏗️ Architecture Overview

### Core Components

**Entities:**
- **User**: Base authentication entity with role-based access
- **Client**: Customer information and booking history
- **Agent**: Staff members assigned to specific agencies
- **Car**: Vehicle inventory with status tracking
- **Location (Rental)**: Booking and rental management
- **Agency**: Rental locations and branch management

**Key Features:**
- **Authentication**: Token-based security with Laravel Sanctum
- **Role Management**: Client, Agent, and Admin permission levels
- **Booking System**: Multi-agency car reservations
- **Document Management**: Automated PDF generation for contracts
- **Notification System**: Email alerts with attachments
- **Fleet Management**: Real-time vehicle status tracking

### Database Design

The system uses a normalized database structure with:
- User authentication and role management
- Client profile and billing information
- Vehicle inventory with categories and pricing
- Booking system with pickup/return tracking
- Document generation and storage
- Amendment system for contract modifications

## 🛠️ Installation & Setup

### 1. Prerequisites

- PHP >= 8.1
- Composer
- Laravel 10+
- Docker (optional)

### 2. Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Then run:

```bash
php artisan migrate
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
php artisan serve
```

### 3. Docker (registered in university registry)

> ⚠️ You must be connected to the university network (to access the dh-iutl.univ-artois.fr registry)

```bash
docker build -t dh-iutl.univ-artois.fr/location-voiture-api .
docker run -p 8000:8000 dh-iutl.univ-artois.fr/location-voiture-api
```

## 🔧 Technical Details

### Technologies Used
- **Laravel 10+**: PHP framework for API development
- **Laravel Sanctum**: Token-based authentication
- **Eloquent ORM**: Database relationships and queries
- **Docker**: Containerization and deployment
- **GitLab CI/CD**: Automated testing and deployment

### Key API Features
- **RESTful Design**: Standard HTTP methods and status codes
- **Token Authentication**: Secure API access with Sanctum
- **Role-Based Access**: Client, Agent, and Admin permissions
- **PDF Generation**: Automated contract and receipt creation
- **Email Integration**: Notifications with document attachments
- **Multi-Agency Support**: Cross-location vehicle rentals
- **Real-Time Status**: Vehicle availability tracking

### Data Management
- **Complex Relationships**: Multi-table joins and constraints
- **Database Seeding**: Test data generation
- **Migration System**: Version-controlled schema changes
- **Validation**: Input sanitization and business rules
- **Error Handling**: Consistent API response format

## 🚀 Deployment

The application is containerized with Docker and includes:
- Automated CI/CD pipeline
- University registry integration
- Environment configuration management
- Database migration handling

This project demonstrates enterprise-level API development with Laravel, showcasing modern web development practices, security implementation, and collaborative software engineering.
