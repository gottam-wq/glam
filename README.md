# Glam by Sanyukta - PHP Website

The Netlify deploy renders the PHP templates to static HTML, publishes those pages and assets from `dist/`, and redirects old `.php` page links. PHP runs only at build time on Netlify. The booking endpoint runs on Netlify Server (Node.js 24), and requests are saved in Netlify Database before the visitor is offered the WhatsApp link.

## Run locally with PHP

Requirements: PHP 7.4+ (works on 8.x).

    php -S localhost:8000
Open http://localhost:8000

## Deploy to a standalone PHP host
Upload the whole folder to `public_html` (cPanel / Hostinger etc.). `data/` must be writable (chmod 755 or 775).

## Pages (one file per tab)
| Page     | File          |
|----------|---------------|
| Home     | index.php     |
| Services | services.php  |
| Gallery  | gallery.php   |
| Packages | packages.php  |
| Contact  | contact.php   |

## Shared parts
- includes/config.php  -> phone, email, address, hours, navigation
- includes/booking.json -> owner, WhatsApp number, and booking services shared by both deployments
- includes/header.php  -> <head>, preloader, header/nav
- includes/footer.php  -> footer, lightbox, JS
- assets/css/style.css, assets/js/main.js, assets/img/*

## Booking form on a standalone PHP host
Contact form validates on the server (CSRF + honeypot), saves each request to `data/bookings.csv`
(blocked from the web via .htaccess) and gives the visitor a WhatsApp button with the message pre-filled.
Set `SEND_EMAIL_ON_BOOKING` to true in config.php to also get an email (needs mail() on your host).
