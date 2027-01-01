# 🏢 Laravel Business Website

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3-FDAE4B?style=flat-square&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

A complete company website with its own admin panel. Visitors get a home page with a banner slider, an about page with counters, services, news, a product portfolio and a contact form. Every text, image and link lives in the database and is edited from a **Filament 3** admin panel with roles and permissions, so no code changes are needed to run the site.

![Home page](./screenshots/home.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🔗 Routes](#-routes)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

### 🌐 Public website

- 🖼️ **Banner slider** with title, text and a call-to-action button.
- ⭐ **Feature cards** right below the slider.
- 🏷️ **About page** with company text, a checklist, an image and animated counters.
- 🛠️ **Services page** with an intro block, skill bars and service cards.
- 📰 **News** with pagination, a "Recent News" sidebar and a view counter on every article.
- 🛍️ **Product portfolio** with category filters and a details page (category, price, gallery, description).
- ✉️ **Contact form** with validation: errors are listed, typed text is kept, and saved messages show a success notice.
- 🔗 **Social links** in the top bar, footer and contact page, all from one database table.
- 📱 **Responsive** Bootstrap layout with a slide-in mobile menu and active-section highlighting.

### 🔐 Admin panel (`/admin`)

- 🔑 **Filament login** and a dashboard with the signed-in user's card.
- 👥 **Users, roles and permissions** (Spatie Laravel Permission, `resource.action` names such as `news.edit`).
- 🧑‍💼 **Two seeded roles**: `superadmin` (everything) and `manager` (read-only content, own profile and sessions).
- 📝 **Content editors** for banners, features, about blocks, statistics, services, categories, products with several images, rich-text news and social links.
- 📬 **Messages inbox** with read/unread status and an unread badge in the sidebar.
- 💻 **Sessions** list (device, IP, last activity) with a button to end a session.
- 🧹 **Storage cleanup**: replaced or deleted images are removed from disk.

## 📸 Screenshots

### 🌐 Website

| Home | About |
| :---: | :---: |
| ![Home](./screenshots/home-full.webp) | ![About](./screenshots/about.webp) |
| **Services** | **Products** |
| ![Services](./screenshots/services.webp) | ![Products](./screenshots/products.webp) |
| **Product details** | **News** |
| ![Product details](./screenshots/product-show.webp) | ![News](./screenshots/news.webp) |
| **News article** | **Contact** |
| ![News article](./screenshots/news-show.webp) | ![Contact](./screenshots/contact.webp) |
| **Contact: validation errors** | **Contact: message sent** |
| ![Contact errors](./screenshots/contact-error.webp) | ![Contact success](./screenshots/contact-success.webp) |

### 📱 Mobile

| Home | Menu | Products | News article |
| :---: | :---: | :---: | :---: |
| ![Mobile home](./screenshots/mobile-home.webp) | ![Mobile menu](./screenshots/mobile-menu.webp) | ![Mobile products](./screenshots/mobile-products.webp) | ![Mobile news](./screenshots/mobile-news.webp) |

### 🔐 Admin panel

| Login | Dashboard |
| :---: | :---: |
| ![Admin login](./screenshots/admin-login.webp) | ![Admin dashboard](./screenshots/admin-dashboard.webp) |
| **Products** | **Edit a product** |
| ![Admin products](./screenshots/admin-products.webp) | ![Admin product edit](./screenshots/admin-product-edit.webp) |
| **News** | **Write a news article** |
| ![Admin news](./screenshots/admin-news.webp) | ![Admin news create](./screenshots/admin-news-create.webp) |
| **Banners** | **Messages** |
| ![Admin banners](./screenshots/admin-banners.webp) | ![Admin messages](./screenshots/admin-messages.webp) |
| **Users** | **Roles** |
| ![Admin users](./screenshots/admin-users.webp) | ![Admin roles](./screenshots/admin-roles.webp) |
| **Role permissions** | **Sessions** |
| ![Admin role edit](./screenshots/admin-role-edit.webp) | ![Admin sessions](./screenshots/admin-sessions.webp) |
| **Social links** | **Profile** |
| ![Admin social links](./screenshots/admin-social-links.webp) | ![Admin profile](./screenshots/admin-profile.webp) |

## 🧭 How to Use

### 👀 Visitors

1. Use the top menu to open **Home**, **About Us**, **Services**, **News**, **Products** and **Contact**.
2. On **Products**, click a category to filter the grid, then open a product.
3. On **News**, open an article; the sidebar lists the five latest ones.
4. On **Contact**, fill in name, email, subject and message and press **Send Message**.

### 🛡️ Administrators

1. Open `/admin` and sign in with a seeded account (see below).
2. Edit each section from the sidebar groups: Home, About Us, Our Services, Products, News and Contact.
3. Under **Roles & Users**, create roles, tick permissions and assign them; the sidebar only shows what a user may see.
4. Read new contact messages under **Contact → Messages**.

## 🚀 Getting Started

### 📋 Requirements

- PHP 8.2+ with `intl`, `zip`, `gd` and the usual Laravel extensions
- Composer
- Node.js 20+ and npm
- MySQL/MariaDB or SQLite

### ⚙️ Install

```bash
git clone https://github.com/Iqbolshoh/laravel-business-website.git
cd laravel-business-website
composer install
cp .env.example .env
php artisan key:generate
```

`.env.example` uses MySQL with the database `business_website`. For a quick start switch to SQLite:

```dotenv
DB_CONNECTION=sqlite
# remove or comment out the other DB_* lines
```

```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000> for the site and <http://127.0.0.1:8000/admin> for the panel. Set `APP_URL` to the address you use, because the admin panel builds image URLs from it.

### 🔑 Demo accounts

| Role | Email |
| --- | --- |
| superadmin | `admin@iqbolshoh.uz` |
| manager | `manager@iqbolshoh.uz` |

The demo password is in `database/seeders/RolePermissionSeeder.php`.

> ⚠️ Change these accounts and passwords before the site goes online.

### 🧪 Tests

```bash
php artisan test
```

## 🔗 Routes

| Method | URL | Purpose |
| --- | --- | --- |
| GET | `/` | Home page |
| GET | `/about` | About page with counters |
| GET | `/services` | Services page |
| GET | `/news` | Paginated news list |
| GET | `/news/{id}` | News article (counts a view) |
| GET | `/products` | Portfolio with category filter |
| GET | `/products/{id}` | Product details |
| GET | `/contact` | Contact page and form |
| POST | `/send_message` | Save a contact message |
| GET | `/admin` | Filament admin panel |

## 🗂 Structure

```
laravel-business-website/
├── app/
│   ├── Filament/Pages/            # Dashboard, Profile
│   ├── Filament/Resources/        # Admin CRUD: banners, news, products, users, roles…
│   ├── Http/Controllers/          # Home, About, Service, News, Products, Contact
│   ├── Models/                    # Banner, News, Product, ProductImage, Message, SocialLink…
│   └── Providers/                 # Filament panel + view composer for social links
├── database/
│   ├── migrations/
│   └── seeders/                   # Demo content, roles, permissions and users
├── public/assets/                 # Bootstrap template assets
├── resources/views/
│   ├── components/                # Header, footer
│   ├── layouts/app.blade.php
│   └── pages/                     # home, about, services, news, products, contact
├── routes/web.php
├── screenshots/
└── tests/
```

## 🛠 Tech Stack

- 🐘 **Laravel 12** (PHP 8.2+)
- 🎛️ **Filament 3** admin panel
- 🔐 **Spatie Laravel Permission** for roles and permissions
- 🎨 **Bootstrap 5**, Bootstrap Icons, AOS, Swiper, GLightbox, Isotope
- ⚡ **Vite** for the front-end build
- 🗄️ **MySQL** or **SQLite**

## 🤝 Contributing

1. Fork the repository and create a branch: `git checkout -b feature/my-change`.
2. Commit your work and run `php artisan test`.
3. Open a pull request with a short description and screenshots for UI changes.

Ideas: multilingual content, a search on news and products, an e-mail notice for new messages.

## 📄 License

Released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
