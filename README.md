# TeamTask Pro - Multi-Tenant SaaS Platform

A production-ready SaaS application for team task management with workspace isolation, role-based access control, and subscription management.

## 🚀 Features
- Multi-tenant workspace architecture
- Role-based access control (Owner, Admin, Member, Guest)
- Subscription tiers with Stripe integration
- Real-time notifications
- Background job processing
- RESTful API with proper versioning

## 🛠️ Tech Stack
- Laravel 11.x
- PostgreSQL 15+
- Redis
- Stripe API
- PHPUnit/Pest Testing

## 📦 Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

## 🧪 Testing
```bash
php artisan test
```

## 📖 API Documentation
Coming soon...

## 🤝 Contributing
This is a portfolio project, but feedback is welcome!

## 📄 License
MIT License