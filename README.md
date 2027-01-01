# Ember & Salt (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/ember-salt-wordpress/actions/workflows/ci.yml/badge.svg)

A full WordPress block theme for **Ember & Salt**, a wood-fired Caribbean kitchen in Kingston, with a filterable menu and live table reservations that know the kitchen's rules. It is a concept site: the business, people, prices and reviews are fictional, and every page says so. No paid plugins or outside services.

**Live site:** https://embersalt.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Screenshots

From the live site, January 2027.

| | |
| --- | --- |
| ![Home: island flavours cooked over open flame](docs/screenshots/home.jpg)<br>Home: island flavours cooked over open flame | ![Book a table with live times](docs/screenshots/book-a-table.jpg)<br>Book a table with live times |
| ![Visit page with the new check-your-status panel](docs/screenshots/status-check.jpg)<br>Visit page with the new check-your-status panel | |

## Features

- A menu built from its own content type, with sections, dietary filters (vegan, gluten-free, spicy), a second price and a "sold out today" switch
- Reservations that count the seats already booked in each slot and only offer times that can fit the party, using seats per slot, the largest table, notice and the last seating
- A dashboard inbox for bookings with statuses: Confirmed, Seated, No-show, Cancelled; a cancel frees the seats again
- A private dining enquiry form with its own inbox: New, Quote sent, Booked, Declined
- An "open now" badge and opening hours driven from one Business details screen
- Spam-protected forms (hidden trap field, time check, rate limit) that save every entry in WordPress before any email is sent
- Restaurant structured data (schema.org) for search engines
- On phones the menu button sits beside Reserve, and footer icons that only pointed at social home pages are hidden
- A status check: every booking, order or message gets a reference (for example EMBER-128) in its thank-you message and email, and visitors enter it with their email under the contact form to see where it stands
- An "at a glance" dashboard widget: for every list, how many are waiting, how many came in this week and in all
- Colours that mean the same thing everywhere: one main action colour for buttons, green for confirmed or done, amber for waiting, grey for closed, and red only for errors (all at WCAG AA contrast)

## Stack

WordPress block theme (full site editing) · PHP 7.4+ · JavaScript (vanilla) · CSS · MySQL · schema.org structured data · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** the whole `ember-salt/` block theme (templates, parts, patterns, styles, `theme.json`, scripts and every PHP file in `inc/`), and `mu-plugins/ember-salt-enhancements.php` (the phone menu button beside Reserve, the hidden footer social icons and contrast fixes).
- **Stock (not in this repo's custom code):** WordPress itself, and `ipsum/`, the WordPress team's Ipsum theme (version 1.0), installed alongside as the shared base theme. Ipsum is not checked by PHPCS.

## Folder layout

```
ember-salt/                      the Ember & Salt block theme
  functions.php              loads the code in inc/
  inc/
    restaurant.php           loads the restaurant code below
    restaurant/              menu.php, reservations.php, private-dining.php
    core.php                 loads the shared core below
    core/                    shared core (nearly the same in all five showcase themes)
      setup.php              builds the demo site on activation
      settings.php           Business details screen (hours, contact, currency)
      fields.php             custom fields on posts
      blocks.php             dynamic blocks
      inbox.php, forms.php   working forms: dashboard inbox, REST endpoint, spam traps
      status-check.php       references and the visitor status check (POST /wp-json/<prefix>/v1/check)
      dashboard.php          the "at a glance" dashboard widget
      media.php, icons.php, helpers.php, seo.php
    content.php              the demo content built on activation
  templates/, parts/         block templates and template parts
  patterns/                  block patterns (page layouts)
  styles/, theme.json        colours, type and spacing
  assets/                    CSS, JavaScript, fonts and photos
ipsum/                       stock Ipsum theme (shared base, not custom)
mu-plugins/
  ember-salt-enhancements.php   site enhancements (loads on its own)
tests/                       PHP tests (php tests/run.php)
phpcs.xml.dist               PHPCS rules
composer.json, composer.lock PHPCS and the WordPress standard
```

## Install

1. Copy `ember-salt/` and `ipsum/` into `wp-content/themes/`.
2. Activate **Ember & Salt** under Appearance > Themes. On activation it builds the whole demo site (pages, menu, sample content and photos).
3. Copy `mu-plugins/ember-salt-enhancements.php` into `wp-content/mu-plugins/`; it loads on its own.
4. Change opening hours, contact details and currency under **Business details** in the dashboard.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (block patterns, which only hold page layout, are left out) and that every file the theme loads by path exists.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
