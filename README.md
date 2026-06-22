<p align="center"><a href="https://RetailEase.com" target="_blank"><img src="https://raw.githubusercontent.com/RetailEase/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/RetailEase-logolockup-cmyk-red.svg" width="400" alt="RetailEase Logo"></a></p>

<p align="center">
<a href="https://github.com/RetailEase/framework/actions"><img src="https://github.com/RetailEase/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/RetailEase/framework"><img src="https://img.shields.io/packagist/dt/RetailEase/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/RetailEase/framework"><img src="https://img.shields.io/packagist/v/RetailEase/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/RetailEase/framework"><img src="https://img.shields.io/packagist/l/RetailEase/framework" alt="License"></a>
</p>

## About RetailEase

RetailEase is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. RetailEase takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://RetailEase.com/docs/routing).
- [Powerful dependency injection container](https://RetailEase.com/docs/container).
- Multiple back-ends for [session](https://RetailEase.com/docs/session) and [cache](https://RetailEase.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://RetailEase.com/docs/eloquent).
- Database agnostic [schema migrations](https://RetailEase.com/docs/migrations).
- [Robust background job processing](https://RetailEase.com/docs/queues).
- [Real-time event broadcasting](https://RetailEase.com/docs/broadcasting).

RetailEase is accessible, powerful, and provides tools required for large, robust applications.

## Learning RetailEase

RetailEase has the most extensive and thorough [documentation](https://RetailEase.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [RetailEase Learn](https://RetailEase.com/learn), where you will be guided through building a modern RetailEase application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including RetailEase, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## RetailEase Sponsors

We would like to extend our thanks to the following sponsors for funding RetailEase development. If you are interested in becoming a sponsor, please visit the [RetailEase Partners program](https://partners.RetailEase.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/RetailEase)**
- **[DevSquad](https://devsquad.com/hire-RetailEase-developers)**
- **[Redberry](https://redberry.international/RetailEase-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the RetailEase framework! The contribution guide can be found in the [RetailEase documentation](https://RetailEase.com/docs/contributions).

## Code of Conduct

In order to ensure that the RetailEase community is welcoming to all, please review and abide by the [Code of Conduct](https://RetailEase.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within RetailEase, please send an e-mail to Taylor Otwell via [taylor@RetailEase.com](mailto:taylor@RetailEase.com). All security vulnerabilities will be promptly addressed.

## License

The RetailEase framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# RetailEase

RetailEase is a multi-tenant retail management and POS platform built with RetailEase MVC.

## Features
- POS and cashier shifts
- Inventory and stock control
- Customers, loyalty, and coupons
- Purchasing and suppliers
- Reports, reconciliation, and profit/loss
- Device sync and installer support

## Requirements
- PHP 8.2+
- MySQL / MariaDB
- Composer
- Node.js
- Web server (Apache/Nginx)

## Installation
1. Copy project files
2. Open /install
3. Follow setup wizard
4. Complete installation
5. Log in

## Local Development
- composer install
- copy .env.example .env
- php artisan key:generate
- php artisan migrate
- php artisan db:seed
- php artisan storage:link
- php artisan serve
