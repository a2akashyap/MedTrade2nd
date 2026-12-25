# Medtrade — Website

The informational website for **Medtrade Private Limited** (Hulhumalé, Malé City, Maldives). It is plain HTML5, CSS and jQuery, with no e-commerce and no build step. All copy comes from the client's *Medtrade Profile 2024*.

## Run locally
```
npx serve .            # or
python3 -m http.server 8000
```
Then open http://localhost:8000. You can also open `index.html` directly in a browser.

## Deploy
Upload the **entire** `website/` folder (including the hidden `.htaccess` file, plus `css/`, `js/` and `images/`) to any static host. Canonical URLs, `sitemap.xml` and `robots.txt` already point at `https://www.medtradehealth.com`.
1. Connect the enquiry form in `contact.html` to a real handler using its `action` attribute. Front-end validation is already in place.
2. Configure the server to serve `404.html` for missing pages (see `.htaccess`).

### Cache busting
Every CSS, JS and logo reference carries a version string, for example `css/layout.css?v=20261127`. **Whenever you change a CSS, JS or logo file, update the `?v=` value in the HTML pages** (a find-and-replace of `?v=20261127` across all pages works). Browsers and server caches then download the new file instead of serving a stale copy. A stale cached `layout.css` was the reason both logos once appeared stacked on the live server.

## Structure
```
website/
├── index.html              Home
├── about.html              Who we are, achievements, vision, mission, values, organisation
├── what-we-do.html         Pharmacies, clinics, distribution, Medco brands, product portfolio
├── solutions.html          Solutions overview + process
├── solutions/*.html        9 solution detail pages
├── partnerships.html       Apollo JV, Narang Medical, Samsung Medison, lab chemicals
├── quality.html            Quality policy, guarantee, compliance standards
├── contact.html            Address, email, enquiry form, map
├── privacy.html · terms.html · accessibility.html · 404.html
├── css/
│   ├── variables.css       Design tokens (colours, type, spacing, shadows, motion). Re-theme here.
│   ├── base.css            Reset, typography, layout grid, utilities, reveal animation
│   ├── components.css      Buttons, badges, cards, forms, process steps, CTA banner
│   └── layout.css          Header, nav, heroes, stats, org chart, partner cards, footer
├── js/main.js              jQuery: icons, header, mobile menu, reveal, parallax, counters, form
├── images/                 Put real photography and the logo here
└── sitemap.xml · robots.txt
```
Pages in `solutions/` use `../` relative paths.

## Conventions
- **Class naming:** BEM-style (`.service-card__title`, `.btn--accent`). State classes use `is-` (`.is-scrolled`, `.is-visible`, `.is-sent`).
- **Header and footer** are repeated in each page. If you change navigation, update every page, or move them to server-side includes.
- **Icons:** Lucide (CDN). Write `<i data-lucide="name" class="icon"></i>`.
- **Animation:** add `class="reveal"` (plus an optional `data-delay="ms"`) to fade an element in on scroll. Add `data-parallax="0.2"` to an image for parallax. Use `data-count="20000"` for an animated counter, and only with verified figures. All motion respects reduced-motion settings.

## Still needed from the client
- **Logo:** the "Medtrade" text wordmark (`.wordmark`) is a stand-in.
- **Photography:** the Unsplash images are placeholders. Replace them with Medtrade or partner photos in `images/`.
- **Partner logos and names:** the imaging, hospital-room and oncology brands appeared only as logos in the PDF. The lab-chemical brand is unnamed.
- **Digital transformation system:** the list of platform features appeared only as an image in the PDF.
- **Phone number and social media links:** not included in the profile.
- **Legal pages:** privacy, terms and accessibility text.
- **Testimonials and news:** none were supplied, so these sections have been left out. They can be added once approved content exists.
