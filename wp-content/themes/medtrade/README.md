# Medtrade WordPress theme

This is a custom WordPress theme for Medtrade Private Limited. It was converted from the original static site, which is kept for reference in `_original-html/` and is blocked from public access. The design, CSS, animations and JavaScript behaviour are unchanged.

## Installation
1. Activate **Appearance → Themes → Medtrade**. On first activation the theme creates the following, skipping anything that already exists:
   - 10 pages: Home, About, What we do, Solutions, Partnerships, Quality, Contact, Privacy policy, Terms of use and Accessibility.
   - 9 Solutions.
   - 4 menus.
   - The static front page setting.
2. If anything is deleted later, **Appearance → Medtrade setup → Create missing content** restores it. It never overwrites existing content.
3. On a live server, install an SMTP plugin so that enquiry emails are delivered. Enquiries are also saved under **Enquiries** even when the email fails.

## Where content is edited
| What | Where |
|---|---|
| Home, About, What we do, Solutions, Partnerships, Quality, Contact | **Pages → [page]**. Each section has its own panel, and every field defaults to the original copy. Leave a field empty to hide that element. |
| The 9 solution pages, the home carousel, the Solutions cards and the ticker | **Solutions** (title, body in the block editor, summary, icon, highlights, image, order) |
| Privacy, Terms, Accessibility and any new page | **Pages**, using the block editor |
| Company name, address, email, phone and website | **Appearance → Customize → Medtrade theme → Company details** |
| Logos (white and green) | **Customize → Site Identity** |
| Header button, CTA banner, footer text, enquiry recipient, default sharing image | **Customize → Medtrade theme** |
| Header, footer and legal links | **Appearance → Menus** (locations: Primary, Mobile, Footer: Company, Footer: Solutions, Footer: Legal) |
| SEO title, meta description, noindex | The **SEO** panel on each page or solution (ignored when Yoast, Rank Math, AIOSEO or SEOPress is active) |

Icons use [Lucide](https://lucide.dev/icons/) names, for example `heart-pulse`. To get the two-column tick list in a solution body, give a List block the CSS class `spec-grid`.

## Structure
```
style.css, functions.php            theme header and bootstrap
header.php, footer.php              site chrome (menus, logos, footer)
front-page.php                      home page (sections in template-parts/front/)
page-templates/*.php                About, What we do, Solutions, Partnerships, Quality, Contact
page.php, single-solution.php, single.php, index.php, 404.php, searchform.php, comments.php
template-parts/                     page hero, CTA banner, process steps, cards, home sections
inc/setup.php                       theme supports, menu locations, image sizes, head cleanup
inc/fields.php, field-config.php    editable section framework and all section definitions
inc/customizer.php                  site-wide settings
inc/post-types.php                  Solution and Enquiry post types
inc/navigation.php                  menu markup, current item, fallbacks
inc/enqueue.php                     assets (versioned from style.css "Version")
inc/contact-form.php                enquiry handler (AJAX and no-JS, nonce, honeypot, rate limit)
inc/seo.php                         titles, meta, Open Graph, JSON-LD, robots, 301s from old .html URLs
inc/content-setup.php, data/seed.php  first-run content
css/, js/, images/                  original design system (+ wordpress.css, admin-fields.*, vendor/lucide)
```

## Images
All photos are hosted locally. Nothing is loaded from Unsplash or any other image host.
- The 10 site photos ship with the theme in `images/stock/`. The installer (and **Appearance → Medtrade setup**) imports them into the **Media Library** with alt text.
- Every page and solution uses its **Featured image** for the header photo. Solutions also use it in the article, the home carousel and when the page is shared.
- Other photos are picked from the Media Library in the page's section panels (Home "Who we are" and "Our guarantee", About "Who we are") and under **Customize → Call-to-action banner** and **Social sharing**. These are stored as attachment IDs.
- Images are output with `wp_get_attachment_image()`, so they get `srcset`/`sizes` and the browser downloads a suitably sized file.
- In code, `stock:<key>` points at a bundled photo (see `inc/media.php`). It resolves to the imported attachment.
- Enable PHP's GD (or Imagick) extension on the server so WordPress can create the smaller image sizes for new uploads.

## Cache busting
Asset URLs carry `?ver=<theme version>`. After changing any CSS or JS file, increase `Version` in `style.css`.

## Still needed from the client
These items carry over from the static site: Medtrade's own photography (the current photos are stock images; replace them by changing each page's Featured image or image field), partner logos, a phone number, and the legal page text.
