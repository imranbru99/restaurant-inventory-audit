# Brightdesk

In Dublin, Brightdesk runs Restaurant Inventory Audit as the daily book of the kitchen, from the first quote to the paid invoice.

![Dashboard of Brightdesk](docs/screenshots/dashboard.svg)

Restaurant Inventory Audit is the restaurant desk Brightdesk runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightdesk
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0106`
- Three roles: owner, lead, and floor
- Sample rows that name Brightdesk and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 206 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightdesk uses Restaurant Inventory Audit to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0106`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightdesk only.

## Books

### Restaurant Inventory Audit

Table `b0106_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **On hand** (`on_hand`, int)
- **Barcode** (`barcode_value`, string)
- **Balance** (`balance_due`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Restaurant Inventory Audit record 1 · Elena Rossi Brightdesk · Brightdesk · 2054.00
- Restaurant Inventory Audit record 2 · Jonas Berg Brightdesk · Brightdesk · 2078.00
- Restaurant Inventory Audit record 3 · Ines Rossi Brightdesk · Brightdesk · 2102.00
- Restaurant Inventory Audit record 4 · Hugo Berg Brightdesk · Brightdesk · 2126.00

### Accounts · Restaurant Inventory Audit

Table `b0106_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Open balance** (`open_balance`, decimal)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Restaurant Inventory Audit party 1 · Greta Rossi Brightdesk · Brightdesk · 2065.00
- Restaurant Inventory Audit party 2 · Luca Berg Brightdesk · Brightdesk · 2089.00
- Restaurant Inventory Audit party 3 · Freya Rossi Brightdesk · Brightdesk · 2113.00
- Restaurant Inventory Audit party 4 · Mateo Berg Brightdesk · Brightdesk · 2137.00

### Money · Brightdesk

Table `b0106_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Restaurant Inventory Audit cash 1 · Clara Rossi Brightdesk · Brightdesk · 2076.00
- Restaurant Inventory Audit cash 2 · Soren Berg Brightdesk · Brightdesk · 2100.00
- Restaurant Inventory Audit cash 3 · Petra Rossi Brightdesk · Brightdesk · 2124.00
- Restaurant Inventory Audit cash 4 · Nolan Berg Brightdesk · Brightdesk · 2148.00

### Crew · Dublin

Table `b0106_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Restaurant Inventory Audit crew 1 · Elena Rossi Brightdesk · Brightdesk · 2087.00
- Restaurant Inventory Audit crew 2 · Jonas Berg Brightdesk · Brightdesk · 2111.00
- Restaurant Inventory Audit crew 3 · Ines Rossi Brightdesk · Brightdesk · 2135.00
- Restaurant Inventory Audit crew 4 · Hugo Berg Brightdesk · Brightdesk · 2159.00

### Suppliers · Restaurant Inventory Audit

Table `b0106_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Restaurant Inventory Audit supply 1 · Greta Rossi Brightdesk · Brightdesk · 2098.00
- Restaurant Inventory Audit supply 2 · Luca Berg Brightdesk · Brightdesk · 2122.00
- Restaurant Inventory Audit supply 3 · Freya Rossi Brightdesk · Brightdesk · 2146.00
- Restaurant Inventory Audit supply 4 · Mateo Berg Brightdesk · Brightdesk · 2170.00

### Diary · Brightdesk

Table `b0106_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Restaurant Inventory Audit diary 1 · Clara Rossi Brightdesk · Brightdesk · 2109.00
- Restaurant Inventory Audit diary 2 · Soren Berg Brightdesk · Brightdesk · 2133.00
- Restaurant Inventory Audit diary 3 · Petra Rossi Brightdesk · Brightdesk · 2157.00
- Restaurant Inventory Audit diary 4 · Nolan Berg Brightdesk · Brightdesk · 2181.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightdesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Brightdesk | manager@restaurant-inventory-audit.test | password | Money, crew, and suppliers |
| Jonas Berg Brightdesk | staff@restaurant-inventory-audit.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Inventory Audit**. The first sample already there is “Restaurant Inventory Audit record 1 · Elena Rossi Brightdesk · Brightdesk”.
3. The lead checks **Money · Brightdesk** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Restaurant Inventory Audit**.
5. The day closes with a line on **Diary · Brightdesk**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightdesk uses it for the desk assistant: draft a reply, summarize **Diary · Brightdesk**, or turn a restaurant note into a customer message in the language of Ireland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Brightdesk uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `BRIG-0106`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Inventory Audit stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Inventory Audit** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightdesk in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

