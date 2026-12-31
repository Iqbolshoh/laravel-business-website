# 🏢 Laravel Business Website

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3-FDAE4B?style=flat-square&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**Laravel Business Website** is a complete company website with its own admin panel. Visitors see a home page with a banner slider, an about page with statistics, services, news, a product portfolio and a contact form. Every text, image and link on the site is stored in the database and can be changed from a **Filament** admin panel with roles and permissions — no code needed.

![Business Website home page](./screenshots/home.webp)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#️-getting-started)
- [Routes](#-routes)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

### Public website

- 🖼️ **Banner slider** — full-width hero slides with a title, text and a button.
- ⭐ **Feature cards** — three highlight cards under the slider.
- 🏷️ **About page** — company text, a bullet list, an image and animated counters (happy clients, projects, support hours…).
- 🛠️ **Services page** — an intro section with skill progress bars and a grid of service cards.
- 📰 **News** — paginated list (3 per page) with a "Recent News" sidebar; each article counts its views.
- 🛍️ **Products** — portfolio grid with category filters and a product page with category, price and description.
- ✉️ **Contact page** — address, email, phone, an embedded Google Map and a contact form. Messages are validated and saved to the database; errors are shown and the typed text is kept.
- 🔗 **Social links everywhere** — the top bar, footer and contact page read the same social links from the database.
- 📱 **Responsive** — Bootstrap 5 layout with a slide-in mobile menu; the current section is highlighted in the menu (also on nested pages such as `/news/1`).

### Admin panel (`/admin`)

- 🔐 **Login** with Filament.
- 👥 **Users, roles and permissions** — Spatie Laravel Permission; permissions use the `resource.action` format (`news.edit`, `product.delete`…).
- 🧑‍💼 **Two seeded roles** — `superadmin` (everything) and `manager` (read-only content + own profile and sessions).
- 📝 **Content management** — banners, features, about, about items, statistics, services, service sections, our services, categories, products (several images per product), news (rich text) and social links.
- 📬 **Messages** — inbox for contact form messages with read/unread status and an unread counter in the sidebar.
- 🙍 **Profile** — change name, email and password.
- 💻 **Sessions** — see active sessions (device, IP, last activity) and end them.
- 🧹 **Clean storage** — uploaded images are removed when a banner, product image, news article or about block is deleted or its image is replaced.

## 👀 Screenshots

| Home page | About |
| :---: | :---: |
| ![Home](./screenshots/home-full.webp) | ![About](./screenshots/about.webp) |
| **Services** | **Products** |
| ![Services](./screenshots/services.webp) | ![Products](./screenshots/products.webp) |
| **Product details** | **News** |
| ![Product details](./screenshots/product-show.webp) | ![News](./screenshots/news.webp) |
| **News article** | **Contact — message sent** |
| ![News article](./screenshots/news-show.webp) | ![Contact](./screenshots/contact-sent.webp) |

### Mobile

<p align="center">
  <img src="./screenshots/mobile-home.webp" alt="Mobile home" width="200">
  <img src="./screenshots/mobile-menu.webp" alt="Mobile menu" width="200">
  <img src="./screenshots/mobile-products.webp" alt="Mobile products" width="200">
  <img src="./screenshots/mobile-news.webp" alt="Mobile news article" width="200">
</p>

### Admin panel

| Login | Dashboard |
| :---: | :---: |
| ![Admin login](./screenshots/admin-login.webp) | ![Admin dashboard](./screenshots/admin-dashboard.webp) |
| **Products** | **Edit a product** |
| ![Admin products](./screenshots/admin-products.webp) | ![Admin edit product](./screenshots/admin-product-edit.webp) |
| **Messages** | **Social links** |
| ![Admin messages](./screenshots/admin-messages.webp) | ![Admin social links](./screenshots/admin-social-links.webp) |
| **Users** | |
| ![Admin users](./screenshots/admin-users.webp) | |

## 🧭 How to Use

### For visitors

1. Browse **Home**, **About Us**, **Services**, **News** and **Products** from the top menu.
2. On **Products**, click a category (App, Product, Branding, Books) to filter the grid, then open a product for its details.
3. On **News**, open an article; the sidebar shows the latest five articles.
4. On **Contact**, fill in your name, email, subject and message and click **Send Message**. A green notice confirms that the message was saved.

### For administrators

1. Open **`/admin`** and sign in with a seeded account (see [Demo accounts](#-demo-accounts)).
2. Use the sidebar groups to edit the site: **Home** (banners, features), **About Us**, **Our Services**, **Products**, **News** and **Contact** (social links, messages).
3. Under **Roles & Users** create roles, tick their permissions and give them to users. The sidebar only shows what the user is allowed to see.
4. Read new contact messages in **Contact → Messages**; the badge shows the number of unread ones.

## 🛠️ Getting Started

### Requirements

- PHP **8.2 – 8.4** with `intl`, `zip`, `gd` and the usual Laravel extensions
- Composer
- Node.js **20+** and npm
- MySQL / MariaDB or SQLite

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-business-website.git
cd laravel-business-website
```

### 2️⃣ Install and configure

```bash
composer install
cp .env.example .env
php artisan key:generate
```

The example config uses MySQL with the database `business_website`. Create it, or switch to SQLite in `.env`:

```dotenv
DB_CONNECTION=sqlite
# and remove the other DB_* lines
```

```bash
touch database/database.sqlite
```

Set `APP_URL` to the address you open in the browser (for example `http://127.0.0.1:8000`) — the admin panel builds image URLs from it.

### 3️⃣ Create the tables with demo data

```bash
php artisan migrate --seed
php artisan storage:link   # makes the demo and uploaded images public
```

The seeders fill every section (banners, about, statistics, services, 12 products in 4 categories, news, messages, social links) and create the roles, permissions and two users.

### 4️⃣ Build the front end and run

```bash
npm install
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000> for the website and <http://127.0.0.1:8000/admin> for the admin panel.

### 🔑 Demo accounts

| Role | Email |
| --- | --- |
| superadmin | `admin@iqbolshoh.uz` |
| manager | `manager@iqbolshoh.uz` |

The demo password is set in `database/seeders/RolePermissionSeeder.php`.

> ⚠️ Change these accounts and passwords before you put the site online.

## 🔗 Routes

| Method | URL | Purpose |
| --- | --- | --- |
| GET | `/` | Home page (banners, features, about, services) |
| GET | `/about` | About page with statistics |
| GET | `/services` | Services page |
| GET | `/news` | News list (paginated) |
| GET | `/news/{id}` | News article (counts a view) |
| GET | `/products` | Product portfolio with category filter |
| GET | `/products/{id}` | Product details |
| GET | `/contact` | Contact page and form |
| POST | `/send_message` | Save a contact message |
| GET | `/admin` | Filament admin panel |

## 📂 Project Structure

```
laravel-business-website/
├── app/
│   ├── Filament/
│   │   ├── Pages/                  # Dashboard, Profile
│   │   └── Resources/              # Admin CRUD: banners, news, products, users, roles…
│   ├── Http/Controllers/           # Home, About, Service, News, Products, Contact
│   ├── Models/                     # Banner, News, Product, ProductImage, Message, SocialLink…
│   └── Providers/
│       ├── Filament/AdminPanelProvider.php
│       └── ViewServiceProvider.php # Shares social links with header, footer and contact
├── database/
│   ├── migrations/                 # One table per site section + permission tables
│   └── seeders/                    # Demo content, roles, permissions and users
├── public/
│   ├── css/main.css                # Site theme
│   ├── js/main.js                  # Mobile menu, slider, counters, portfolio filter
│   └── vendor/                     # Bootstrap, AOS, Swiper, GLightbox, Isotope, PureCounter
├── resources/views/
│   ├── layouts/app.blade.php       # Public layout (meta tags, assets)
│   ├── components/                 # header, footer, pagination
│   ├── pages/                      # home, about, services, news, products, contact
│   └── filament/pages/             # Custom admin pages
├── routes/web.php                  # Public routes
├── storage/app/public/             # Demo images
└── screenshots/                    # Images used in this README
```

## 🖥 Technologies Used

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-FDAE4B?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

- **Spatie Laravel Permission** — roles and permissions
- **AOS, Swiper, GLightbox, Isotope, PureCounter** — animations, slider, lightbox, filters and counters

## 🤝 Contributing

Contributions are welcome! Some ideas:

- multi-language content (for example Uzbek, Russian and English);
- a search box and categories for news;
- email or Telegram notification when a new contact message arrives;
- spam protection for the contact form (rate limit or captcha);
- SEO fields (title, description, image) per news article and product.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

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
